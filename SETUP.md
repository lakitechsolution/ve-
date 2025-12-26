# Quick Setup Guide

## Prerequisites
- PHP 7.4+
- MySQL 5.7+
- Web server (Apache/Nginx)

## Step-by-Step Setup

### 1. Clone Repository
```bash
git clone https://github.com/yourusername/laki-veh.git
cd laki-veh
```

### 2. Database Setup
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE laki_veh;"

# Import schema
mysql -u root -p laki_veh < database.sql
```

### 3. Configure Database
```bash
# Copy example config
cp includes/db.php.example includes/db.php

# Edit includes/db.php with your credentials
nano includes/db.php  # or use your preferred editor
```

### 4. Create Upload Directory
```bash
mkdir -p uploads/vehicles
chmod 755 uploads/vehicles
```

### 5. Set Permissions
```bash
# Linux/Mac
chmod 755 uploads/
chmod 755 uploads/vehicles/

# Windows (if needed)
# Right-click folder > Properties > Security > Edit permissions
```

### 6. Access Application
- Open browser: `http://localhost/laki-veh/`
- Login with admin credentials:
  - Username: `admin`
  - Password: `admin123`

## Post-Installation

1. **Change Admin Password** - Immediately after first login
2. **Configure Registration Fee** - Edit `seller_payment.php` if needed
3. **Review Security Settings** - Check PHP configuration
4. **Set Up Email** - Configure if email notifications are needed

## Troubleshooting

### Database Connection Error
- Verify credentials in `includes/db.php`
- Check MySQL service is running
- Ensure database exists

### Upload Not Working
- Check `uploads/vehicles/` directory exists
- Verify directory permissions (755 or 777)
- Check PHP `upload_max_filesize` setting

### Session Issues
- Ensure `session_start()` is called
- Check PHP session configuration
- Verify session directory is writable

## Production Checklist

- [ ] Change default admin password
- [ ] Update database credentials
- [ ] Set proper file permissions
- [ ] Enable HTTPS/SSL
- [ ] Configure error logging
- [ ] Set up backups
- [ ] Review security settings
- [ ] Test all functionality
- [ ] Update social media links if needed

