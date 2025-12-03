# Migration Guide: Legacy to Modernized PHP Blog

This guide helps you migrate from the old PHP blog application to the modernized version.

## Overview of Changes

The application has been completely refactored to use modern PHP practices while maintaining all existing functionality. The main changes are:

1. Database layer: `mysql_*` → PDO with prepared statements
2. Configuration: Hardcoded credentials → `.env` file
3. Security: MD5 passwords → `password_hash()` with bcrypt
4. Code structure: Procedural → Object-oriented with namespaces
5. Dependencies: None → Composer-ready (optional)

## Migration Steps

### Step 1: Backup Your Data

Before migrating, backup your existing database:

```bash
mysqldump -u root -p blog > blog_backup.sql
```

### Step 2: Update Database Schema (Optional)

The modernized version adds some recommended fields. Run this SQL:

```sql
USE blog;

-- Add timestamps if they don't exist
ALTER TABLE posts 
  ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- Add index for performance
ALTER TABLE posts ADD INDEX idx_created (created_at);
```

Or simply run the provided setup script:
```bash
mysql -u root -p < setup_db.sql
```

### Step 3: Configure Environment Variables

Create your `.env` file from the example:

```bash
cp .env.example .env
```

Update `.env` with your database credentials:

```env
DB_HOST=localhost
DB_NAME=blog
DB_USER=root
DB_PASSWORD=your_actual_password
```

### Step 4: Update Admin Password

The old version used MD5 hashing (`3bc2e28ca8940090c3d80c851784a5d5` for password "roberto"). 

Generate a new secure hash:

```bash
php generate_password.php roberto
```

Copy the generated hash to your `.env` file:

```env
ADMIN_USERNAME=roberto
ADMIN_PASSWORD_HASH=$2y$10$4KNOUvEm/5xPiz4WOYBlVejAfeY8MExLB/QPuzzNh/BVxhQ.dGi9m
```

### Step 5: Replace Old Files

Replace the old PHP files with the modernized versions. The new file structure is:

```
Before:                   After:
-----------------        -----------------
backend.php       →      backend.php (updated)
index.php         →      index.php (updated)
login.php         →      login.php (updated)
logout.php        →      logout.php (updated)
admin/            →      admin/ (updated)
                         + src/ (new directory)
                         + vendor/ (new directory)
                         + .env (new file)
                         + composer.json (new file)
```

### Step 6: Set Permissions

Protect your `.env` file:

```bash
chmod 600 .env
```

Make scripts executable:

```bash
chmod +x generate_password.php test_basic.php
```

### Step 7: Test the Migration

Run the basic test suite:

```bash
php test_basic.php
```

Expected output:
```
Test 1: Autoloader... ✓ PASS
Test 2: Config loading... ✓ PASS
Test 3: Environment variables... ✓ PASS
Test 4: Password hashing... ✓ PASS
Test 5: Input sanitization... ✓ PASS
Test 6: PDO extension... ✓ PASS
Test 7: PHP version (>= 7.4)... ✓ PASS

Summary: 7 passed, 0 failed
```

### Step 8: Test the Application

1. **Test main page**: Visit `index.php` - should display existing posts
2. **Test login**: Login with your configured credentials
3. **Test admin panel**: Access `admin/index.php` - should list posts
4. **Test post creation**: Create a new post through admin panel

## Configuration Reference

### Old vs New Configuration

**Old (hardcoded in backend.php):**
```php
mysql_connect('localhost', 'root', 'macbook');
mysql_select_db('blog');
```

**New (.env file):**
```env
DB_HOST=localhost
DB_NAME=blog
DB_USER=root
DB_PASSWORD=macbook
```

### Old vs New Authentication

**Old (login.php):**
```php
$username = "roberto";
$password = "3bc2e28ca8940090c3d80c851784a5d5"; // MD5 hash
if (MD5($_POST['password']) == $password) {
    // login
}
```

**New (.env + Auth class):**
```env
ADMIN_USERNAME=roberto
ADMIN_PASSWORD_HASH=$2y$10$... // bcrypt hash
```
```php
$auth = new PhpBlog\Auth();
if ($auth->login($_POST['user'], $_POST['password'])) {
    // login
}
```

## Troubleshooting

### "Class not found" errors

**Problem**: PHP can't find the new classes.

**Solution**: Ensure `vendor/autoload.php` exists and is being included:
```php
require_once __DIR__ . '/vendor/autoload.php';
```

### "Database connection failed"

**Problem**: PDO can't connect to MySQL.

**Solutions**:
1. Check `.env` credentials are correct
2. Verify MySQL is running: `systemctl status mysql`
3. Test connection manually:
   ```bash
   mysql -h localhost -u root -p blog
   ```
4. Ensure PDO MySQL extension is enabled:
   ```bash
   php -m | grep pdo_mysql
   ```

### "Login not working"

**Problem**: Can't login with old password.

**Solution**: Old MD5 hashes are incompatible. Generate new password:
```bash
php generate_password.php your_password
```
Update `.env` with the new hash.

### "Posts not displaying"

**Problem**: Old code used `mysql_fetch_assoc($result)`.

**Solution**: New code provides `$posts` array. Check that `backend.php` is properly included.

### Permission denied on .env

**Problem**: Can't read `.env` file.

**Solution**: Check file permissions:
```bash
chmod 600 .env
chown www-data:www-data .env  # adjust for your web server user
```

## Rollback Procedure

If you need to rollback to the old version:

1. Restore database backup:
   ```bash
   mysql -u root -p blog < blog_backup.sql
   ```

2. Replace files with old versions

3. Remove new files:
   ```bash
   rm -rf src/ vendor/ .env composer.json
   ```

## Security Notes

### What's Improved

1. **SQL Injection**: Old code was vulnerable, new code uses prepared statements
2. **XSS**: Old code didn't escape output, new code uses `htmlspecialchars()`
3. **Password Security**: MD5 is broken, bcrypt is secure
4. **Credential Exposure**: Hardcoded credentials → environment variables

### Post-Migration Checklist

- [ ] Database credentials removed from source code
- [ ] `.env` file protected (chmod 600)
- [ ] `.env` added to `.gitignore`
- [ ] Admin password updated to bcrypt hash
- [ ] Tested login functionality
- [ ] Tested post creation
- [ ] Verified posts display correctly
- [ ] Confirmed no error messages with sensitive data

## Support

For issues specific to the modernization:

1. Check this migration guide
2. Review `README.md` for configuration details
3. Run `php test_basic.php` to verify basic functionality
4. Check PHP error logs for detailed error messages

## Benefits of Migration

After migrating, your application will have:

- ✓ Protection against SQL injection
- ✓ Protection against XSS attacks
- ✓ Secure password storage
- ✓ No hardcoded credentials
- ✓ Modern PHP code structure
- ✓ Better error handling
- ✓ Easier maintenance
- ✓ Compatibility with PHP 8.x
- ✓ Foundation for future improvements
