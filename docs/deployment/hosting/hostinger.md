# Hostinger Deployment Guide

## Prerequisites
- Hostinger Business or Premium hosting plan
- Domain name
- SSH access enabled
- Git installed on your local machine
- Composer installed locally

## Step 1: Server Setup

### 1.1 Create Hosting Account
1. Log in to Hostinger control panel
2. Select or purchase a hosting plan
3. Set up your domain

### 1.2 Configure PHP
```bash
# Via Hostinger control panel:
1. Go to Advanced > PHP Configuration
2. Set PHP version to 8.2
3. Configure PHP settings:
   - memory_limit = 256M
   - max_execution_time = 300
   - upload_max_filesize = 64M
   - post_max_size = 64M
```

### 1.3 Create Database
```bash
1. Go to MySQL Databases in control panel
2. Create new database
3. Create database user
4. Assign user to database with all privileges
```

## Step 2: Application Deployment

### 2.1 Upload Application
```bash
# Via SSH
git clone https://github.com/AlAhmedElHamed/ecomleads.git
cd ecomleads
composer install --no-dev
npm install
npm run build

# Or via FTP
1. Compress your application
2. Upload via FTP client
3. Extract on server
```

### 2.2 Configure Environment
```bash
# Create and edit .env file
cp .env.example .env
nano .env

# Set production values
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Generate application key
php artisan key:generate
```

### 2.3 Directory Permissions
```bash
# Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## Step 3: Web Server Configuration

### 3.1 Configure Nginx
```nginx
# /etc/nginx/conf.d/yourdomain.conf
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /home/username/public_html/public;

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
```

### 3.2 SSL Configuration
```bash
# Via Hostinger control panel:
1. Go to SSL/TLS
2. Enable SSL for your domain
3. Wait for certificate installation
4. Force HTTPS in .htaccess
```

## Step 4: Database Setup

### 4.1 Run Migrations
```bash
php artisan migrate --force
```

### 4.2 Seed Database (if needed)
```bash
php artisan db:seed --force
```

## Step 5: Cron Jobs

### 5.1 Configure Scheduler
```bash
# Add to crontab
* * * * * cd /path/to/your/project && php artisan schedule:run >> /dev/null 2>&1
```

### 5.2 Queue Worker
```bash
# Install Supervisor
apt-get install supervisor

# Create configuration
nano /etc/supervisor/conf.d/ecomleads-worker.conf

[program:ecomleads-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/your/project/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=8
redirect_stderr=true
stdout_logfile=/path/to/your/project/storage/logs/worker.log
```

## Step 6: Cache Configuration

### 6.1 Clear and Cache Routes
```bash
php artisan route:cache
php artisan config:cache
php artisan view:cache
```

### 6.2 Optimize Composer
```bash
composer install --optimize-autoloader --no-dev
```

## Step 7: Post-Deployment

### 7.1 Verify Installation
1. Test application in browser
2. Check error logs
3. Verify all features work
4. Test file uploads
5. Verify queue processing

### 7.2 Monitor Performance
1. Enable Hostinger statistics
2. Monitor error logs
3. Check application logs
4. Monitor database performance

## Troubleshooting

### Common Issues
1. **500 Server Error**
   - Check storage permissions
   - Verify .env configuration
   - Check PHP version

2. **Database Connection Error**
   - Verify database credentials
   - Check database host
   - Verify database exists

3. **Asset Loading Issues**
   - Run npm run build
   - Check public directory permissions
   - Verify symlinks

### Support Contacts
- Hostinger Support: support@hostinger.com
- Technical Team: tech@yourdomain.com
