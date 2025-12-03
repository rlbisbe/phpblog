# PHP Blog Application (Modernized)

A modernized PHP blog application following current best practices and security standards.

## What's New

This application has been modernized with the following improvements:

### Security Enhancements
- **PDO with Prepared Statements**: Replaced deprecated `mysql_*` functions with PDO, preventing SQL injection vulnerabilities
- **Password Security**: Replaced weak MD5 hashing with `password_hash()` and `password_verify()` using bcrypt
- **Input Validation & Sanitization**: All user inputs are validated and sanitized using `htmlspecialchars()` and prepared statements
- **XSS Prevention**: All output is properly escaped to prevent cross-site scripting attacks
- **Secure Sessions**: Session cookies configured with HttpOnly, SameSite, and optional Secure flags
- **Environment-Based Configuration**: Database credentials and sensitive data moved from code to `.env` file

### Modern PHP Practices
- **Dependency Management**: Added `composer.json` for package management (PHP 7.4+ required)
- **PSR-4 Autoloading**: Organized code with namespaces and autoloading
- **Separation of Concerns**: Code split into logical classes (Config, Database, Post, Auth)
- **Error Handling**: Proper exception handling with try-catch blocks and error logging
- **Object-Oriented Design**: Business logic encapsulated in reusable classes

### Code Quality
- **Type Safety**: Proper parameter validation and type checking
- **Single Responsibility**: Each class has a clear, focused purpose
- **DRY Principle**: Eliminated code duplication (multiple DB connections, repeated sanitization)

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.2+
- PDO MySQL extension enabled

### Setup Steps

1. **Clone or download the repository**

2. **Configure the database**
   ```bash
   mysql -u root -p << EOF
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

3. **Configure environment variables**
   ```bash
   cp .env.example .env
   # Edit .env with your database credentials
   ```

4. **Generate admin password hash**
   ```bash
   php -r "echo password_hash('your_password', PASSWORD_DEFAULT) . PHP_EOL;"
   ```
   Copy the hash to `.env` as `ADMIN_PASSWORD_HASH`

5. **Set up permissions**
   ```bash
   chmod 600 .env
   ```

6. **Access the application**
   - Main page: `http://localhost/index.php`
   - Admin login: Use the username and password configured in `.env`

## Configuration

All configuration is managed through the `.env` file:

```env
# Database Configuration
DB_HOST=localhost
DB_NAME=blog
DB_USER=root
DB_PASSWORD=your_password
DB_CHARSET=utf8mb4

# Admin Credentials
ADMIN_USERNAME=roberto
ADMIN_PASSWORD_HASH=$2y$10$...

# Application Configuration
APP_TITLE=Titulo de la aplicacion
APP_SUBTITLE=Subtitulo de la aplicacion

# Session Configuration
SESSION_COOKIE_SECURE=false  # Set to true if using HTTPS
SESSION_COOKIE_HTTPONLY=true
SESSION_COOKIE_SAMESITE=Strict
```

**Important**: Never commit `.env` to version control. Use `.env.example` as a template.

## Architecture

### Directory Structure
```
phpblog/
├── src/                    # Application classes
│   ├── Auth.php           # Authentication and session management
│   ├── Config.php         # Environment configuration loader
│   ├── Database.php       # PDO database connection
│   └── Post.php           # Post model and operations
├── admin/                 # Admin interface
│   ├── index.php          # Admin dashboard
│   ├── new_post.php       # New post form
│   └── add_new_post.php   # Post creation handler
├── vendor/                # Dependencies and autoloader
├── backend.php            # Legacy compatibility layer
├── index.php              # Main blog page
├── login.php              # Login handler
├── logout.php             # Logout handler
├── .env                   # Environment configuration
├── .env.example           # Example configuration
├── composer.json          # Dependency definition
└── README.md              # This file
```

### Key Classes

**PhpBlog\Config**
- Loads and manages environment variables from `.env` file
- Provides centralized configuration access
- Singleton pattern for consistent configuration

**PhpBlog\Database**
- PDO-based database connection with prepared statements
- Connection pooling (singleton pattern)
- Exception-based error handling
- SQL injection prevention

**PhpBlog\Post**
- Post model with CRUD operations
- Input validation and sanitization
- Uses prepared statements for all queries

**PhpBlog\Auth**
- Secure authentication with password_hash/verify
- Session management with security flags
- Input sanitization

## Security Features

1. **SQL Injection Prevention**: All database queries use PDO prepared statements
2. **XSS Prevention**: All output is escaped with `htmlspecialchars()`
3. **Password Security**: Bcrypt hashing via `password_hash()`
4. **Session Security**: HttpOnly, SameSite cookies
5. **Input Validation**: All user inputs validated before processing
6. **Error Handling**: Sensitive errors logged, generic messages shown to users
7. **No Hardcoded Credentials**: All secrets in `.env` file

## Migration Notes

### Breaking Changes
- **Password Format**: Old MD5 passwords need to be regenerated with `password_hash()`
- **PHP Version**: Requires PHP 7.4+ (was compatible with older versions)
- **Configuration**: Database credentials now in `.env` instead of hardcoded

### Backward Compatibility
- Cookie-based authentication still works for existing code
- All existing functionality maintained (display posts, add posts, admin access)
- URL structure and page names unchanged

## Usage

### For Users
1. Visit `index.php` to view blog posts
2. Login using the form at the bottom
3. Access admin panel to create new posts

### For Administrators
1. Navigate to `admin/index.php` after logging in
2. Click "New post" to create a post
3. Fill in title and text
4. Submit to publish

### For Developers
```php
// Example: Get all posts
$postModel = new PhpBlog\Post();
$posts = $postModel->getAllPosts();

// Example: Add a new post
$postModel->addPost('My Title', 'My content');

// Example: Authenticate a user
$auth = new PhpBlog\Auth();
if ($auth->login($username, $password)) {
    // Login successful
}
```

## Troubleshooting

**Database connection fails**
- Check `.env` credentials
- Ensure MySQL is running
- Verify PDO MySQL extension is enabled: `php -m | grep pdo_mysql`

**Session issues**
- Check PHP session directory is writable
- If using HTTPS, set `SESSION_COOKIE_SECURE=true`

**Autoload errors**
- Ensure `vendor/autoload.php` exists
- Check file permissions

## Future Improvements

Potential enhancements for consideration:
- CSRF token protection
- Rate limiting for login attempts
- Post editing and deletion functionality
- Pagination for posts
- Rich text editor
- User registration system
- API endpoints (REST/JSON)
- Unit and integration tests
- Docker containerization

## License

This is a modernization of an existing PHP blog application.
