# Security Policy

## Supported Versions

We provide security updates for the following versions:

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | :white_check_mark: |

## Security Features

### Authentication & Authorization
- Password hashing using bcrypt
- Session-based authentication
- Role-based access control (RBAC)
- Protected admin routes

### Input Validation
- SQL injection prevention with prepared statements
- XSS protection with htmlspecialchars
- Input sanitization on all user inputs
- File upload validation

### Data Protection
- Sensitive credentials excluded from version control
- Database credentials in separate config file
- Session security settings

## Reporting a Vulnerability

If you discover a security vulnerability, please email security@lakiveh.com with:
- Description of the vulnerability
- Steps to reproduce
- Potential impact
- Suggested fix (if any)

We will respond within 48 hours and work with you to address the issue.

## Security Best Practices

### For Developers
1. Always use prepared statements for database queries
2. Sanitize all user inputs
3. Validate file uploads
4. Use htmlspecialchars for output
5. Never commit sensitive credentials
6. Keep dependencies updated
7. Review code for security issues

### For Administrators
1. Change default admin password immediately
2. Use strong passwords
3. Keep software updated
4. Regular security audits
5. Monitor access logs
6. Set up proper file permissions
7. Use HTTPS in production
8. Regular database backups

## Known Security Considerations

- Default admin credentials must be changed
- File upload directory should have restricted permissions
- Database credentials should be kept secure
- Session configuration should be reviewed for production

## Security Updates

Security updates will be released as needed. Please keep your installation updated.

