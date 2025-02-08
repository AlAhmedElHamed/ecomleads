# EcomLeads Deployment Guide

## Overview
This guide provides comprehensive instructions for deploying EcomLeads to production environments. Follow these guides in sequence to ensure a proper setup.

## Table of Contents

### 1. Hosting Setup
- [Hostinger Deployment Guide](hosting/hostinger.md)
- [DigitalOcean Deployment Guide](hosting/digitalocean.md)
- [Server Requirements](hosting/requirements.md)
- [Domain Configuration](hosting/domain.md)

### 2. Services Configuration
- [Social Media Apps Setup](services/social-media.md)
- [Payment Gateways](services/payment.md)
- [Email Configuration](services/email.md)
- [Redis Setup](services/redis.md)
- [Queue Worker Setup](services/queue.md)

### 3. Security Setup
- [SSL Configuration](security/ssl.md)
- [Firewall Setup](security/firewall.md)
- [Environment Security](security/environment.md)
- [File Permissions](security/permissions.md)

### 4. Monitoring
- [Server Monitoring](monitoring/server.md)
- [Application Monitoring](monitoring/application.md)
- [Error Tracking](monitoring/errors.md)
- [Performance Monitoring](monitoring/performance.md)

### 5. Backup
- [Database Backup](backup/database.md)
- [File Backup](backup/files.md)
- [Automated Backup](backup/automation.md)
- [Disaster Recovery](backup/recovery.md)

## Deployment Checklist

### Pre-deployment
- [ ] Review server requirements
- [ ] Prepare environment variables
- [ ] Configure social media apps
- [ ] Set up payment gateways
- [ ] Prepare SSL certificates
- [ ] Configure domain settings

### Deployment
- [ ] Upload application files
- [ ] Install dependencies
- [ ] Configure web server
- [ ] Set up database
- [ ] Configure Redis
- [ ] Set up queue workers
- [ ] Configure supervisor
- [ ] Set file permissions

### Post-deployment
- [ ] Run database migrations
- [ ] Configure scheduled tasks
- [ ] Set up monitoring
- [ ] Configure backups
- [ ] Test all features
- [ ] Monitor error logs

## Quick Start

1. Clone the repository
```bash
git clone https://github.com/AlAhmedElHamed/ecomleads.git
```

2. Install dependencies
```bash
composer install --no-dev
npm install --production
```

3. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Set up database
```bash
php artisan migrate --force
```

5. Build assets
```bash
npm run build
```

## Support

For deployment issues or questions:
- Create an issue in the repository
- Contact support team
- Check server logs for detailed error messages

## Prerequisites

### Server Requirements
- PHP 8.2+
- MySQL 8.0+ or MariaDB 10.3+
- Redis 6.0+
- Node.js 16.0+
- Nginx/Apache
- SSL certificate
- Composer 2.0+
- Git

### Environment Setup
1. Clone repository
2. Install dependencies
3. Configure environment
4. Set up database
5. Configure queues
6. Set up caching

## Installation Steps

### 1. Clone Repository
```bash
git clone [repository-url]
cd ecomlead
```

### 2. Install Dependencies
```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

### 3. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
```bash
php artisan migrate --force
php artisan db:seed --force
```

### 5. Storage Configuration
```bash
php artisan storage:link
```

### 6. Cache Configuration
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Queue Setup

### Supervisor Configuration
```ini
[program:ecomlead-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/ecomlead/artisan queue:work redis --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=8
redirect_stderr=true
stdout_logfile=/var/log/ecomlead-worker.log
```

### Redis Configuration
```env
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

## Security Setup

### SSL Configuration
```nginx
server {
    listen 443 ssl;
    server_name example.com;
    
    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/key.pem;
    
    root /path/to/ecomlead/public;
    
    # ... rest of configuration
}
```

### File Permissions
```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

## Monitoring Setup

### Laravel Horizon
```bash
php artisan horizon:install
php artisan horizon:publish
```

### Health Checks
```bash
php artisan health:check
```

## Backup Configuration

### Database Backups
```bash
php artisan backup:run
```

### Backup Schedule
```php
// app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    $schedule->command('backup:clean')->daily()->at('01:00');
    $schedule->command('backup:run')->daily()->at('02:00');
}
```

## Performance Optimization

### Opcache Configuration
```ini
opcache.enable=1
opcache.memory_consumption=512
opcache.interned_strings_buffer=64
opcache.max_accelerated_files=32531
opcache.validate_timestamps=0
opcache.save_comments=1
opcache.fast_shutdown=0
```

### Nginx Configuration
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
    
    location = /index.php {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## Deployment Process

### Pre-deployment Checklist
1. Run tests
2. Check dependencies
3. Backup database
4. Prepare release
5. Update documentation

### Deployment Steps
1. Enable maintenance mode
2. Pull latest changes
3. Install dependencies
4. Run migrations
5. Clear caches
6. Restart queues
7. Disable maintenance mode

### Post-deployment Checks
1. Verify application status
2. Check error logs
3. Monitor performance
4. Test critical features
5. Verify integrations

## Rollback Procedure

### Quick Rollback
```bash
php artisan down
git reset --hard HEAD^
php artisan migrate:rollback
php artisan up
```

### Database Rollback
```bash
php artisan migrate:rollback --step=1
```

## Troubleshooting

### Common Issues
1. Permission errors
2. Cache issues
3. Queue failures
4. Database connections
5. Integration errors

### Debug Commands
```bash
php artisan debug:queues
php artisan debug:jobs
php artisan debug:cache
