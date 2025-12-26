# GitHub Upload Guide

This guide will help you upload the LAKI VEH project to GitHub.

## Prerequisites

- Git installed on your system
- GitHub account
- GitHub repository created (empty or with README)

## Step 1: Initialize Git Repository

If you haven't already initialized git:

```bash
cd "C:\xampp\htdocs\LAKI VEH"
git init
```

## Step 2: Add All Files

```bash
git add .
```

This will add all files except those in `.gitignore`:
- ✅ All PHP files
- ✅ HTML files
- ✅ SQL files
- ✅ Documentation files
- ✅ Configuration examples
- ❌ `includes/db.php` (sensitive credentials)
- ❌ `uploads/` directory (user uploads)

## Step 3: Create Initial Commit

```bash
git commit -m "Initial commit: LAKI VEH Vehicle Marketplace Platform v1.0.0

Features:
- User registration and authentication
- Vehicle listing and management
- Admin approval system
- Seller registration fee payment
- Sales transaction management
- Direct seller contact (Call/WhatsApp)
- Complete admin dashboard
- Purchase progress tracking"
```

## Step 4: Connect to GitHub

### Option A: Create New Repository on GitHub
1. Go to GitHub.com
2. Click "New repository"
3. Name it: `laki-veh` (or your preferred name)
4. **DO NOT** initialize with README, .gitignore, or license (we already have these)
5. Click "Create repository"

### Option B: Use Existing Repository
If you already have a repository, use its URL.

## Step 5: Add Remote and Push

```bash
# Add remote repository
git remote add origin https://github.com/YOUR_USERNAME/laki-veh.git

# Rename branch to main (if needed)
git branch -M main

# Push to GitHub
git push -u origin main
```

## Step 6: Verify Upload

1. Go to your GitHub repository
2. Verify all files are present
3. Check that `includes/db.php` is NOT in the repository
4. Verify `uploads/` directory is NOT in the repository
5. Check that all documentation files are present

## Step 7: Set Up Repository Settings

### Add Repository Description
"PHP-based vehicle marketplace platform for buyers and sellers"

### Add Topics/Tags
- php
- mysql
- vehicle-marketplace
- e-commerce
- php-mysql
- marketplace

### Add Website URL (if applicable)
Your live website URL

## Step 8: Create Releases

For version 1.0.0:

```bash
# Create a tag
git tag -a v1.0.0 -m "Release version 1.0.0 - Initial release"

# Push tags
git push origin v1.0.0
```

Then on GitHub:
1. Go to Releases
2. Click "Create a new release"
3. Choose tag v1.0.0
4. Add release notes from CHANGELOG.md
5. Publish release

## Important Notes

### ✅ What's Included
- All source code files
- Database schema files
- Documentation (README, SETUP, etc.)
- Configuration examples
- License file
- .gitignore file

### ❌ What's Excluded (by .gitignore)
- `includes/db.php` - Database credentials
- `uploads/` - User uploaded files
- Log files
- Temporary files
- IDE configuration files
- OS-specific files

### 🔒 Security Reminders
- Never commit `includes/db.php` with real credentials
- Review all files before committing
- Use `db.php.example` as template
- Keep sensitive data out of version control

## Updating Repository

After making changes:

```bash
# Check status
git status

# Add changes
git add .

# Commit changes
git commit -m "Description of changes"

# Push to GitHub
git push origin main
```

## Branching Strategy

For feature development:

```bash
# Create feature branch
git checkout -b feature/new-feature

# Make changes and commit
git add .
git commit -m "Add new feature"

# Push branch
git push origin feature/new-feature

# Create Pull Request on GitHub
```

## Troubleshooting

### Authentication Issues
If you get authentication errors:
```bash
# Use personal access token instead of password
# Or set up SSH keys
```

### Large Files
If you have large files:
- Ensure they're in .gitignore
- Use Git LFS if needed for large assets

### Merge Conflicts
Resolve conflicts before pushing:
```bash
git pull origin main
# Resolve conflicts
git add .
git commit -m "Resolve conflicts"
git push origin main
```

## Next Steps After Upload

1. ✅ Update README.md with your repository URL
2. ✅ Add repository description on GitHub
3. ✅ Set up GitHub Pages (if needed)
4. ✅ Configure branch protection (for main branch)
5. ✅ Add collaborators (if working in team)
6. ✅ Set up GitHub Actions (for CI/CD if needed)
7. ✅ Add issue templates (optional)
8. ✅ Enable Discussions (optional)

Your code is now ready for GitHub! 🚀

