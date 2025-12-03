# Post-Installation Checklist

Use this checklist to verify your phpblog installation is properly configured and secure.

## ✅ Installation Checklist

### Database Setup
- [ ] MySQL/MariaDB is installed and running
- [ ] Database 'blog' has been created
- [ ] Table 'posts' exists with correct schema
- [ ] Database user has necessary permissions (SELECT, INSERT, UPDATE, DELETE on blog.*)
- [ ] Can connect to database using credentials from .env

**Test command:**
```bash
mysql -h localhost -u root -p blog -e "SHOW TABLES;"
```

### Configuration Files
- [ ] `.env` file exists
- [ ] `.env` has correct database credentials
- [ ] `.env` permissions set to 600 (owner read/write only)
- [ ] `.env` is in `.gitignore`
- [ ] Admin password hash is set in `.env`
- [ ] Admin username is set in `.env`

**Test commands:**
```bash
test -f .env && echo "✓ .env exists" || echo "✗ .env missing"
ls -l .env | grep -q "rw-------" && echo "✓ .env permissions correct" || echo "✗ .env permissions wrong"
grep -q "\.env" .gitignore && echo "✓ .env in .gitignore" || echo "✗ .env not in .gitignore"
```

### PHP Environment
- [ ] PHP version is 7.4 or higher
- [ ] PDO extension is loaded
- [ ] PDO MySQL driver is available
- [ ] File permissions are correct
- [ ] Web server can read PHP files

**Test commands:**
```bash
php --version | grep -E "PHP [7-9]\.[4-9]|PHP [8-9]"
php -m | grep -E "^PDO$"
php -m | grep -E "^pdo_mysql$"
```

### Application Files
- [ ] All PHP files have no syntax errors
- [ ] `vendor/autoload.php` exists
- [ ] `src/` directory contains all class files
- [ ] Test suite passes

**Test commands:**
```bash
find . -name "*.php" -not -path "./vendor/*" -exec php -l {} \; 2>&1 | grep -q "No syntax errors" && echo "✓ Syntax OK"
php test_basic.php
```

### Security Configuration
- [ ] Session cookie security flags are configured
- [ ] Admin password uses bcrypt (starts with $2y$)
- [ ] No hardcoded credentials in source code
- [ ] Error reporting is appropriate for environment
- [ ] Web server denies access to .env file

**Verify:**
```bash
# Check password hash format
grep "ADMIN_PASSWORD_HASH=" .env | grep -q '\$2y\$' && echo "✓ Using bcrypt" || echo "✗ Not using bcrypt"

# Check for hardcoded credentials
grep -r "mysql_connect\|password\s*=\s*['\"]" --include="*.php" . 2>/dev/null | grep -v ".env" | grep -v "test_" && echo "✗ Found hardcoded credentials" || echo "✓ No hardcoded credentials"
```

## ✅ Functionality Tests

### Main Page (index.php)
- [ ] Page loads without errors
- [ ] Blog title displays correctly
- [ ] Subtitle displays correctly
- [ ] Posts are displayed (if any exist)
- [ ] Login form is visible when not logged in
- [ ] No PHP errors or warnings shown

**Manual test:** Visit `http://localhost/phpblog/index.php`

### Login System
- [ ] Can access login form
- [ ] Correct credentials allow login
- [ ] Incorrect credentials are rejected
- [ ] After login, redirected to admin panel
- [ ] "Logged in as [username]" message appears
- [ ] Cookie is set properly

**Manual test:** 
1. Enter correct username and password
2. Click submit
3. Verify successful login message
4. Check browser developer tools → Application → Cookies

### Admin Panel
- [ ] Cannot access admin panel without login
- [ ] Can access admin panel after login
- [ ] Welcome message shows username
- [ ] Posts list displays correctly
- [ ] "New post" link is visible
- [ ] "Log out" link is visible

**Manual test:** Visit `http://localhost/phpblog/admin/index.php`

### Create New Post
- [ ] Can access new post form (when logged in)
- [ ] Form has title field
- [ ] Form has text field
- [ ] Cannot submit empty title or text
- [ ] Successfully creates post with valid data
- [ ] New post appears in posts list
- [ ] New post appears on main page

**Manual test:**
1. Click "New post" in admin panel
2. Fill in title and text
3. Submit
4. Verify post is created
5. Check main page for new post

### Logout
- [ ] Logout link works
- [ ] After logout, cannot access admin panel
- [ ] After logout, login form appears on main page
- [ ] Session is properly cleared

**Manual test:** Click "Log out" and verify redirect

## ✅ Security Tests

### SQL Injection Protection
- [ ] Single quote in title doesn't break application
- [ ] SQL keywords in content don't execute
- [ ] Post creation with malicious input is safe

**Test:** Create post with title: `Test' OR '1'='1`
**Expected:** Post is created safely, no SQL error

### XSS Protection
- [ ] JavaScript in title is escaped
- [ ] HTML tags in content are escaped
- [ ] Script tags are not executed

**Test:** Create post with title: `<script>alert('XSS')</script>`
**Expected:** Script displays as text, doesn't execute

### Authentication Security
- [ ] Cannot access admin pages without login
- [ ] Session expires appropriately
- [ ] Password attempts don't reveal timing information

**Test:** Try accessing `admin/index.php` without logging in
**Expected:** "You shouldn't be here" message

### Cookie Security
- [ ] HttpOnly flag is set on cookies
- [ ] SameSite attribute is set
- [ ] Secure flag is set (if using HTTPS)

**Test:** Check browser Developer Tools → Application → Cookies
**Expected:** See HttpOnly and SameSite flags

## ✅ Production Readiness

### HTTPS Configuration (Production Only)
- [ ] SSL/TLS certificate is installed
- [ ] HTTPS is enforced
- [ ] SESSION_COOKIE_SECURE=true in .env
- [ ] All resources load over HTTPS

### Web Server Configuration
- [ ] .env file is not accessible via web
- [ ] Directory listing is disabled
- [ ] PHP version is not exposed in headers
- [ ] Appropriate error pages are configured

**Test:** Try accessing `http://yoursite.com/.env`
**Expected:** 403 Forbidden or 404 Not Found

### Backup Strategy
- [ ] Database backup scheduled
- [ ] Application files backup scheduled
- [ ] .env file backup (separate from code)
- [ ] Backup restore tested

### Monitoring
- [ ] Error logging is configured
- [ ] Error log location is known
- [ ] Log file permissions are secure
- [ ] Log rotation is configured

**Check error log:**
```bash
tail -f /var/log/php_errors.log  # adjust path as needed
```

### Performance
- [ ] Page load times are acceptable
- [ ] Database queries are efficient
- [ ] No N+1 query problems
- [ ] Appropriate caching is in place (if needed)

## ✅ Documentation Review

- [ ] README.md has been read
- [ ] QUICKSTART.md instructions followed
- [ ] SECURITY.md has been reviewed
- [ ] MIGRATION.md (if upgrading) has been reviewed
- [ ] Team members are aware of changes

## Common Issues & Solutions

### Issue: "Database connection failed"
**Solution:** Check .env credentials, ensure MySQL is running

### Issue: "Class not found"
**Solution:** Ensure vendor/autoload.php exists and is being included

### Issue: "Permission denied"
**Solution:** Check file permissions, especially .env (should be 600)

### Issue: "Cannot login"
**Solution:** Regenerate password hash with generate_password.php

### Issue: "Posts not displaying"
**Solution:** Check database has posts, verify backend.php is included

### Issue: "Session issues"
**Solution:** Check PHP session directory is writable

## Deployment Verification Script

Run this script to perform automated checks:

```bash
#!/bin/bash
echo "=== PHP Blog Installation Verification ==="
echo ""

# PHP version
echo -n "PHP version (>=7.4): "
php --version | grep -oP 'PHP \K[0-9.]+' | awk '{if ($1 >= 7.4) print "✓ PASS ("$1")"; else print "✗ FAIL ("$1")"}'

# PDO extension
echo -n "PDO extension: "
php -m | grep -q "^PDO$" && echo "✓ PASS" || echo "✗ FAIL"

# PDO MySQL
echo -n "PDO MySQL driver: "
php -m | grep -q "^pdo_mysql$" && echo "✓ PASS" || echo "✗ FAIL"

# .env exists
echo -n ".env file exists: "
test -f .env && echo "✓ PASS" || echo "✗ FAIL"

# .env permissions
echo -n ".env permissions (600): "
ls -l .env 2>/dev/null | grep -q "^-rw-------" && echo "✓ PASS" || echo "✗ FAIL"

# Syntax check
echo -n "PHP syntax check: "
find . -name "*.php" -not -path "./vendor/*" -not -path "./.git/*" -exec php -l {} \; 2>&1 | grep -q "Errors parsing" && echo "✗ FAIL" || echo "✓ PASS"

# Test suite
echo ""
echo "Running test suite..."
php test_basic.php

echo ""
echo "=== Verification Complete ==="
```

## Final Sign-Off

Installation completed by: _________________

Date: _________________

Verified by: _________________

Notes:
_______________________________________________________________
_______________________________________________________________
_______________________________________________________________

---

**Next Steps:**
1. ✅ Complete this checklist
2. 📝 Document any custom configurations
3. 👥 Train team members
4. 🔄 Set up monitoring
5. 💾 Schedule backups
6. 🚀 Deploy to production (if applicable)
