# Deployment Guide

This guide will help you deploy LAKI VEH to a production server.

## Pre-Deployment Checklist

- [ ] Change default admin password
- [ ] Update database credentials
- [ ] Configure proper file permissions
- [ ] Set up SSL/HTTPS
- [ ] Configure error logging
- [ ] Set up database backups
- [ ] Review security settings
- [ ] Test all functionality

## Server Requirements

- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Apache 2.4+ or Nginx 1.18+
- mod_rewrite enabled (Apache)
- PHP extensions: mysqli, gd, mbstring

## Step 1: Upload Files

Upload all project files to your web server:
```bash
# Using FTP/SFTP or Git
git clone https://github.com/yourusername/laki-veh.git
# Or upload via FTP client
```

## Step 2: Database Setup

1. Create database on your server
2. Import database schema:
```bash
mysql -u username -p database_name < database.sql
```

## Step 3: Configure Database

1. Copy example config:
```bash
cp includes/db.php.example includes/db.php
```

2. Edit `includes/db.php` with production credentials:
```php
$host = 'your_db_host';
$dbname = 'your_database_name';
$username = 'your_db_username';
$password = 'your_secure_password';
```

## Step 4: Set Permissions

```bash
# Set directory permissions
chmod 755 uploads/
chmod 755 uploads/vehicles/
chmod 644 includes/db.php

# Set ownership (adjust user/group as needed)
chown www-data:www-data uploads/ -R
```

## Step 5: Configure PHP

Update `php.ini` settings:
```ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
memory_limit = 256M
session.save_path = "/var/lib/php/sessions"
```

## Step 6: Apache Configuration

### Virtual Host Example
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /var/www/laki-veh
    
    <Directory /var/www/laki-veh>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/laki-veh-error.log
    CustomLog ${APACHE_LOG_DIR}/laki-veh-access.log combined
</VirtualHost>
```

### Enable .htaccess (if using)
Ensure `.htaccess` is enabled in Apache configuration.

## Step 7: Nginx Configuration

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/laki-veh;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\. {
        deny all;
    }
}
```

## Step 8: SSL/HTTPS Setup

Use Let's Encrypt or your SSL provider:
```bash
# Let's Encrypt example
certbot --apache -d yourdomain.com
```

## Step 9: Security Hardening

1. **Disable directory listing** in `.htaccess`:
```apache
Options -Indexes
```

2. **Protect sensitive files**:
```apache
<FilesMatch "^(db\.php|\.git)">
    Order allow,deny
    Deny from all
</FilesMatch>
```

3. **Set secure session settings** in PHP:
```php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.use_strict_mode', 1);
```

## Step 10: Database Backups

Set up automated backups:
```bash
# Cron job example (daily backup)
0 2 * * * mysqldump -u username -p password database_name > /backups/laki-veh-$(date +\%Y\%m\%d).sql
```

## Step 11: Monitoring

- Set up error logging
- Monitor server resources
- Set up uptime monitoring
- Configure email alerts for errors

## Post-Deployment

1. Test all functionality
2. Verify file uploads work
3. Test user registration and login
4. Test admin functions
5. Verify email notifications (if configured)
6. Check mobile responsiveness
7. Test on different browsers

## Troubleshooting

### 500 Internal Server Error
- Check file permissions
- Review error logs
- Verify PHP version
- Check .htaccess syntax

### Database Connection Failed
- Verify credentials
- Check database server is running
- Verify network connectivity
- Check firewall rules

### Upload Not Working
- Check directory permissions
- Verify PHP upload settings
- Check disk space
- Review error logs

## Support

For deployment issues, check:
- Server error logs
- PHP error logs
- Database error logs
- Application error messages

