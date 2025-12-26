# LAKI VEH - Vehicle Marketplace Platform

A comprehensive PHP-based vehicle marketplace platform where buyers and sellers can connect directly without brokers. The platform includes user management, vehicle listings, sales management, and admin approval systems.

## 🚗 Features

### For Buyers
- Browse available vehicles
- Search vehicles by make, model, or description
- Contact sellers directly via Call or WhatsApp
- Purchase vehicles with price negotiation
- Track purchase progress
- View purchase history

### For Sellers
- Register and pay registration fee
- Upload vehicle listings with images
- Manage vehicle inventory
- Track sales and pending transactions
- Direct communication with buyers

### For Administrators
- Approve/reject user registrations
- Approve/reject vehicle listings
- Manage sales transactions
- View comprehensive dashboard with statistics
- Monitor platform activity

## 📋 Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB)
- Apache/Nginx web server
- XAMPP/WAMP/LAMP (for local development)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/laki-veh.git
cd laki-veh
```

### 2. Database Setup

#### Option A: Using SQL Files
```bash
# Import the complete database
mysql -u root -p < database.sql

# OR for fresh installation
mysql -u root -p < database_dump.sql
```

#### Option B: Using Migrations (for existing database)
```bash
mysql -u root -p laki_veh < migrations.sql
```

### 3. Configure Database Connection

Copy the example database configuration file:
```bash
cp includes/db.php.example includes/db.php
```

Edit `includes/db.php` and update with your database credentials:
```php
$host = 'localhost';
$dbname = 'laki_veh';
$username = 'your_username';
$password = 'your_password';
```

### 4. Set Up Upload Directory

Create the uploads directory and set proper permissions:
```bash
mkdir -p uploads/vehicles
chmod 755 uploads/vehicles
```

### 5. Configure Web Server

#### For XAMPP:
1. Place the project in `C:\xampp\htdocs\LAKI VEH\` (Windows) or `/opt/lampp/htdocs/LAKI VEH/` (Linux)
2. Access via `http://localhost/LAKI VEH/`

#### For Apache:
Create a virtual host or place in your web root directory.

#### For Nginx:
Configure your server block to point to the project directory.

## 🔐 Default Admin Credentials

- **Username:** `admin`
- **Password:** `admin123`

**⚠️ Important:** Change the admin password immediately after first login!

## 📁 Project Structure

```
LAKI VEH/
├── includes/
│   ├── auth.php          # Authentication functions
│   ├── db.php            # Database configuration (not in git)
│   └── db.php.example    # Database configuration template
├── uploads/              # Uploaded files (not in git)
│   └── vehicles/         # Vehicle images
├── assets/               # Static assets (CSS, JS, images)
│   └── css/
│       └── style.css     # Main stylesheet
├── add_vehicle.php       # Add new vehicle listing
├── admin_dashboard.php    # Admin main dashboard
├── admin_sales.php        # Manage sales
├── admin_users.php        # Manage users
├── admin_vehicles.php     # Approve/reject vehicles
├── browse_vehicles.php    # Browse available vehicles
├── dashboard.php          # User dashboard
├── index.html             # Homepage (static)
├── index.php              # Homepage (with login check)
├── login.php              # User login
├── logout.php             # User logout
├── my_purchases.php       # Buyer purchase history
├── my_vehicles.php         # Seller vehicle list
├── purchase_vehicle.php   # View vehicle details & purchase
├── register.php           # User registration
├── seller_payment.php     # Seller registration fee payment
├── view_sale_progress.php # View sale progress
├── database.sql           # Database schema
├── database_dump.sql      # Complete database dump
├── migrations.sql         # Database migrations
├── .gitignore            # Git ignore file
├── .htaccess             # Apache configuration
├── LICENSE               # MIT License
├── README.md             # This file
├── SETUP.md              # Quick setup guide
├── CONTRIBUTING.md       # Contribution guidelines
├── DEPLOYMENT.md         # Deployment guide
├── SECURITY.md           # Security policy
└── CHANGELOG.md          # Version history
```

## 🗄️ Database Schema

The database consists of 5 main tables:

1. **users** - User accounts (buyers, sellers, admins)
2. **vehicles** - Vehicle listings
3. **sales** - Sales transactions
4. **sales_progress** - Sale progress tracking
5. **seller_payments** - Seller registration fee payments

See `database.sql` for complete schema details.

## 🔧 Configuration

### Registration Fee
The seller registration fee is set in `seller_payment.php`:
```php
$registration_fee = 5000; // Change this value as needed
```

### Vehicle Approval
All vehicles require admin approval before being visible to buyers. Admins can approve/reject vehicles from the admin panel.

## 🌐 Social Media Links

The footer includes links to:
- Facebook: https://www.facebook.com/lakimotors
- TikTok: https://www.tiktok.com/@lakivehicles

## 🔒 Security Features

- Password hashing using bcrypt
- SQL injection prevention with prepared statements
- Session-based authentication
- Role-based access control
- Input validation and sanitization
- XSS protection with htmlspecialchars

## 📝 Features in Detail

### User Registration
- Role selection (Buyer/Seller)
- Email and username uniqueness validation
- Password strength requirements
- Admin approval required for activation

### Seller Features
- Registration fee payment required before uploading vehicles
- Vehicle image upload support
- Vehicle approval workflow
- Sales tracking

### Buyer Features
- Vehicle browsing and search
- Direct seller contact (Call/WhatsApp)
- Purchase request system
- Purchase progress tracking

### Admin Features
- User management (approve/suspend/activate)
- Vehicle approval system
- Sales transaction management
- Comprehensive dashboard with statistics

## 🐛 Troubleshooting

### Database Connection Issues
- Verify database credentials in `includes/db.php`
- Ensure MySQL service is running
- Check database name exists

### Upload Issues
- Verify `uploads/vehicles/` directory exists
- Check directory permissions (755 or 777)
- Ensure PHP upload_max_filesize is adequate

### Session Issues
- Ensure `session_start()` is called before any output
- Check PHP session configuration

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👥 Authors

- LAKI VEH Development Team

## 🙏 Acknowledgments

- Bootstrap for UI framework
- Font Awesome for icons
- PHP community for excellent documentation

## 📞 Support

For support, email support@lakiveh.com or contact through the platform.

## 📚 Additional Documentation

- [SETUP.md](SETUP.md) - Quick setup guide
- [DEPLOYMENT.md](DEPLOYMENT.md) - Production deployment guide
- [CONTRIBUTING.md](CONTRIBUTING.md) - How to contribute
- [SECURITY.md](SECURITY.md) - Security policy
- [GITHUB_SETUP.md](GITHUB_SETUP.md) - GitHub upload instructions
- [PRE_UPLOAD_CHECKLIST.md](PRE_UPLOAD_CHECKLIST.md) - Pre-upload checklist

## 🚀 Quick Start

1. Clone repository: `git clone https://github.com/yourusername/laki-veh.git`
2. Import database: `mysql -u root -p < database.sql`
3. Configure: `cp includes/db.php.example includes/db.php` and edit
4. Set permissions: `chmod 755 uploads/vehicles/`
5. Access: `http://localhost/laki-veh/`
6. Login: username `admin`, password `admin123`

---

**⚠️ Important Notes:**
- Change default admin credentials immediately
- Configure database connection before use
- Set up proper file permissions
- Review security settings for production
- See [DEPLOYMENT.md](DEPLOYMENT.md) for production deployment

