# Quick Start Guide

Get the modernized PHP blog up and running in 5 minutes.

## Prerequisites Check

```bash
# Check PHP version (need 7.4+)
php --version

# Check PDO MySQL extension
php -m | grep pdo_mysql

# Check MySQL is running
systemctl status mysql  # or: service mysql status
```

## Installation (5 Steps)

### 1. Setup Database
```bash
mysql -u root -p << 'EOF'
CREATE DATABASE IF NOT EXISTS blog;
USE blog;
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
EOF
```

Or use the provided script:
```bash
mysql -u root -p < setup_db.sql
```

### 2. Configure Environment
```bash
# Copy example config
cp .env.example .env

# Edit with your credentials
nano .env  # or vi, vim, etc.
```

Update these values:
```env
DB_HOST=localhost
DB_NAME=blog
DB_USER=root
DB_PASSWORD=your_mysql_password
```

### 3. Generate Admin Password
```bash
# Generate password hash
php generate_password.php your_admin_password

# Copy the output to .env
# ADMIN_PASSWORD_HASH=$2y$10$...
```

### 4. Set Permissions
```bash
chmod 600 .env
```

### 5. Test Installation
```bash
# Run test suite
php test_basic.php

# Expected: All tests pass
```

## Access the Application

- **Main page**: `http://localhost/phpblog/index.php`
- **Login**: Use username/password from `.env`
- **Admin panel**: `http://localhost/phpblog/admin/index.php` (after login)

## Common Commands

```bash
# Test PHP syntax
php -l filename.php

# Generate new password hash
php generate_password.php newpassword

# Check configuration
php -r "require 'vendor/autoload.php'; var_dump(PhpBlog\Config::getInstance()->getDbConfig());"

# View error log (location varies)
tail -f /var/log/apache2/error.log
tail -f /var/log/php-fpm/www-error.log
```

## Quick Troubleshooting

| Problem | Solution |
|---------|----------|
| Can't login | Regenerate password hash with `generate_password.php` |
| Database error | Check `.env` credentials, ensure MySQL is running |
| Class not found | Check `vendor/autoload.php` exists |
| Permission denied | Run `chmod 600 .env` |
| Session issues | Check PHP session directory is writable |

## Development Workflow

```bash
# 1. Make changes to code
nano src/Post.php

# 2. Check syntax
php -l src/Post.php

# 3. Test
php test_basic.php

# 4. View in browser
# http://localhost/phpblog/
```

## Key Files Reference

| File | Purpose |
|------|---------|
| `.env` | Configuration (DO NOT commit) |
| `backend.php` | Legacy compatibility layer |
| `src/Config.php` | Configuration loader |
| `src/Database.php` | Database connection |
| `src/Post.php` | Post operations |
| `src/Auth.php` | Authentication |
| `index.php` | Main blog page |
| `login.php` | Login handler |
| `admin/index.php` | Admin dashboard |

## Next Steps

1. ✅ Application running
2. 📖 Read `README.md` for detailed documentation
3. 🔒 Review `SECURITY.md` for security features
4. 🔄 Check `MIGRATION.md` if upgrading from old version

## Need Help?

- **Documentation**: See `README.md`
- **Migration**: See `MIGRATION.md`
- **Security**: See `SECURITY.md`
- **Changes**: See `CHANGES.md`

## Production Checklist

Before deploying to production:

- [ ] Update `.env` with production credentials
- [ ] Set `SESSION_COOKIE_SECURE=true` (if using HTTPS)
- [ ] Run `chmod 600 .env`
- [ ] Test login functionality
- [ ] Test post creation
- [ ] Configure web server to deny access to `.env`
- [ ] Enable HTTPS
- [ ] Set up regular database backups
- [ ] Configure error logging
- [ ] Test all functionality

---

**Ready in 5 minutes!** ⚡
