# DigitalOcean Deployment Guide

## Prerequisites
- DigitalOcean account
- Domain name
- SSH key pair
- Basic command line knowledge

## Step 1: Server Setup

### 1.1 Create Droplet
```bash
# Recommended Configuration:
- Ubuntu 22.04 LTS
- 4GB RAM / 2 vCPUs minimum
- 80GB SSD Disk
- Enable monitoring
- Choose datacenter closest to users
```

### 1.2 Initial Server Setup
```bash
# Connect to your server
ssh root@your_server_ip

# Update system
apt update && apt upgrade -y

# Create new user
adduser ecomleads
usermod -aG sudo ecomleads

# Set up SSH keys
mkdir -p /home/ecomleads/.ssh
cp ~/.ssh/authorized_keys /home/ecomleads/.ssh/
chown -R ecomleads:ecomleads /home/ecomleads/.ssh
chmod 700 /home/ecomleads/.ssh
chmod 600 /home/ecomleads/.ssh/authorized_keys
```

### 1.3 Install Required Software
```bash
# Install PHP and extensions
apt install -y php8.2-fpm php8.2-cli php8.2-mysql php8.2-curl \
    php8.2-gd php8.2-mbstring php8.2-xml php8.2-zip php8.2-bcmath \
    php8.2-intl php8.2-redis

# Install Nginx
apt install -y nginx

# Install MySQL
apt install -y mysql-server

# Install Redis
apt install -y redis-server

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
apt install -y nodejs

# Install Composer
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer
```

## Step 2: Web Server Configuration

### 2.1 Configure Nginx
```nginx
# /etc/nginx/sites-available/ecomleads
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/ecomleads/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}

# Enable site
ln -s /etc/nginx/sites-available/ecomleads /etc/nginx/sites-enabled/
```

### 2.2 Configure PHP-FPM
```ini
# /etc/php/8.2/fpm/php.ini
memory_limit = 256M
upload_max_filesize = 64M
post_max_size = 64M
max_execution_time = 300
max_input_vars = 3000
```

## Step 3: Database Setup

### 3.1 Secure MySQL
```bash
# Run MySQL secure installation
mysql_secure_installation

# Create database and user
mysql -u root -p
CREATE DATABASE ecomleads;
CREATE USER 'ecomleads'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON ecomleads.* TO 'ecomleads'@'localhost';
FLUSH PRIVILEGES;
```

### 3.2 Configure Redis
```bash
# Edit Redis configuration
nano /etc/redis/redis.conf

# Set password
requirepass your_redis_password

# Restart Redis
systemctl restart redis
```

## Step 4: Application Deployment

### 4.1 Clone and Setup Application
```bash
# Clone repository
cd /var/www
git clone https://github.com/AlAhmedElHamed/ecomleads.git
cd ecomleads

# Install dependencies
composer install --no-dev
npm install
npm run build

# Set permissions
chown -R www-data:www-data /var/www/ecomleads
chmod -R 755 /var/www/ecomleads
chmod -R 775 storage bootstrap/cache
```

### 4.2 Configure Environment
```bash
# Copy and edit .env
cp .env.example .env
nano .env

# Generate key
php artisan key:generate

# Run migrations
php artisan migrate --force

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Step 5: SSL Configuration

### 5.1 Install Certbot
```bash
# Install Certbot
apt install -y certbot python3-certbot-nginx

# Obtain SSL certificate
certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Auto-renewal
certbot renew --dry-run
```

## Step 6: Queue Worker Setup

### 6.1 Configure Supervisor
```bash
# Install Supervisor
apt install -y supervisor

# Create configuration
nano /etc/supervisor/conf.d/ecomleads-worker.conf

[program:ecomleads-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/ecomleads/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=8
redirect_stderr=true
stdout_logfile=/var/www/ecomleads/storage/logs/worker.log

# Update Supervisor
supervisorctl reread
supervisorctl update
supervisorctl start ecomleads-worker:*
```

## Step 7: Monitoring Setup

### 7.1 Configure Monitoring
```bash
# Install monitoring tools
apt install -y prometheus node-exporter

# Set up DigitalOcean monitoring
1. Enable in control panel
2. Install do-agent
3. Configure alerts
```

### 7.2 Configure Logging
```bash
# Install log rotation
nano /etc/logrotate.d/ecomleads

/var/www/ecomleads/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
}
```

## Step 8: Backup Configuration

### 8.1 Setup Automated Backups
```bash
# Install backup tools
apt install -y restic

# Configure backup script
nano /root/backup.sh

#!/bin/bash
# Backup database
mysqldump -u root -p"password" ecomleads > /backup/ecomleads_$(date +%Y%m%d).sql

# Backup files
tar -czf /backup/ecomleads_files_$(date +%Y%m%d).tar.gz /var/www/ecomleads

# Upload to DigitalOcean Spaces
s3cmd put /backup/* s3://your-bucket/

# Make executable
chmod +x /root/backup.sh

# Add to crontab
0 2 * * * /root/backup.sh
```

## Troubleshooting

### Common Issues
1. **Permission Issues**
   ```bash
   # Fix storage permissions
   chown -R www-data:www-data storage bootstrap/cache
   chmod -R 775 storage bootstrap/cache
   ```

2. **Queue Not Processing**
   ```bash
   # Check supervisor status
   supervisorctl status
   
   # Restart workers
   supervisorctl restart all
   ```

3. **Database Connection Issues**
   ```bash
   # Check MySQL status
   systemctl status mysql
   
   # Check connection
   mysql -u ecomleads -p
   ```

### Monitoring Commands
```bash
# Check Nginx status
systemctl status nginx

# Check PHP-FPM status
systemctl status php8.2-fpm

# Check Redis status
systemctl status redis

# View logs
tail -f /var/www/ecomleads/storage/logs/laravel.log
