# Contributing to LAKI VEH

Thank you for your interest in contributing to LAKI VEH! This document provides guidelines and instructions for contributing.

## Code of Conduct

- Be respectful and considerate
- Provide constructive feedback
- Follow the project's coding standards
- Test your changes thoroughly

## Development Setup

1. Fork the repository
2. Clone your fork: `git clone https://github.com/yourusername/laki-veh.git`
3. Set up the database (see README.md)
4. Copy `includes/db.php.example` to `includes/db.php` and configure
5. Create a new branch: `git checkout -b feature/your-feature-name`

## Coding Standards

### PHP
- Use PSR-12 coding standards
- Always use prepared statements for database queries
- Sanitize all user inputs
- Use meaningful variable names
- Add comments for complex logic

### HTML/CSS
- Use semantic HTML
- Follow Bootstrap conventions
- Keep CSS organized and commented

### Security
- Never commit sensitive data (passwords, API keys)
- Always validate and sanitize inputs
- Use prepared statements (no direct SQL queries)
- Implement proper authentication checks

## Commit Messages

Use clear, descriptive commit messages:
- `Add: Feature description`
- `Fix: Bug description`
- `Update: What was updated`
- `Remove: What was removed`

## Pull Request Process

1. Ensure your code follows the coding standards
2. Test all functionality thoroughly
3. Update documentation if needed
4. Create a clear PR description
5. Reference any related issues

## Reporting Issues

When reporting bugs, please include:
- PHP version
- Database version
- Steps to reproduce
- Expected vs actual behavior
- Screenshots if applicable

## Feature Requests

For feature requests, please:
- Describe the feature clearly
- Explain the use case
- Suggest implementation approach if possible

Thank you for contributing!

