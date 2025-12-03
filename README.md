# PHPBlog - Modern PHP Blog Application

A modernized PHP blog application with secure database operations, session-based authentication, and Docker support.

## Features

- **Modern PHP**: Built with PHP 8.2+ and object-oriented architecture
- **Secure Database**: PDO with prepared statements to prevent SQL injection
- **Session Authentication**: Secure session-based user authentication
- **Environment Configuration**: Externalized configuration using environment variables
- **Docker Ready**: Complete Docker and docker-compose setup
- **Composer Integration**: PSR-4 autoloading for clean code organization

## Requirements

- PHP 8.0 or higher
- MySQL 8.0 or higher
- Composer
- Docker and Docker Compose (for containerized deployment)

## Quick Start with Docker

1. **Copy the environment file:**
   ```bash
   cp .env.example .env
   ```

2. **Edit `.env` with your configuration** (optional, defaults work for development)

3. **Start the application:**
   ```bash
   docker-compose up -d
   ```

4. **Access the blog:**
   - Blog: http://localhost:8080
   - Default credentials:
     - Username: `roberto`
     - Password: Check AUTH_PASSWORD in .env (default MD5 hash provided)

5. **Stop the application:**
   ```bash
   docker-compose down
   ```

## Manual Installation

1. **Install dependencies:**
   ```bash
   composer install
   ```

2. **Configure environment variables:**
   ```bash
   cp .env.example .env
   # Edit .env with your database credentials
   ```

3. **Create the database:**
   ```sql
   CREATE DATABASE blog;
   USE blog;
   SOURCE init.sql;
   ```

4. **Configure your web server** to point to the phpblog directory

5. **Access the application** through your web server

## Environment Variables

All configuration is managed through environment variables:

| Variable | Description | Default |
|----------|-------------|---------|
| DB_HOST | Database host | localhost |
| DB_NAME | Database name | blog |
| DB_USER | Database user | root |
| DB_PASSWORD | Database password | (empty) |
| AUTH_USERNAME | Admin username | roberto |
| AUTH_PASSWORD | Admin password (MD5 hash) | 3bc2e28ca8940090c3d80c851784a5d5 |
| MYSQL_ROOT_PASSWORD | MySQL root password (Docker only) | rootpassword |

## Project Structure

```
phpblog/
├── admin/              # Admin panel pages
│   ├── add_new_post.php
│   ├── index.php
│   └── new_post.php
├── config/             # Configuration files
│   └── config.php
├── src/                # PHP classes (PSR-4)
│   ├── Database.php    # PDO database wrapper
│   └── Posts.php       # Post management
├── backend.php         # Core backend logic
├── index.php           # Public homepage
├── login.php           # Login handler
├── logout.php          # Logout handler
├── composer.json       # Composer configuration
├── Dockerfile          # Docker image definition
├── docker-compose.yml  # Docker services definition
├── init.sql            # Database initialization
└── .env.example        # Environment template
```

## Usage

### Viewing Posts

Visit the homepage to see all published blog posts.

### Admin Access

1. Log in using the login form on the homepage
2. Default credentials: `roberto` / password (see .env for hash)
3. Access the admin panel to:
   - View all posts
   - Create new posts
   - Manage content

### Adding a New Post

1. Log in to the admin panel
2. Click "New post"
3. Fill in the title and text
4. Submit the form

## Security Features

- **SQL Injection Protection**: All database queries use prepared statements
- **XSS Prevention**: All output is properly escaped with `htmlspecialchars()`
- **Session Security**: Secure session-based authentication with proper cleanup
- **Access Control**: Admin pages check for valid authentication
- **No Hardcoded Secrets**: All sensitive data in environment variables

## Modernization Details

This application has been modernized from legacy PHP code:

### Database Layer
- Replaced deprecated `mysql_*` functions with PDO
- Implemented prepared statements throughout
- Created Database class for connection management

### Authentication
- Migrated from cookie-based to session-based authentication
- Improved session security and cleanup

### Architecture
- Refactored from procedural to object-oriented code
- Implemented PSR-4 autoloading
- Separated concerns into logical classes

### Configuration
- Externalized all configuration to environment variables
- No hardcoded credentials in source code

### Deployment
- Added Docker support for easy deployment
- Created docker-compose setup for full stack

## Development

### Running Tests
```bash
# Add your tests here
```

### Building Docker Image
```bash
docker build -t phpblog:latest .
```

### Accessing Database
```bash
# Via docker-compose
docker-compose exec mysql mysql -u bloguser -p blog
```

## Troubleshooting

### Can't connect to database
- Check DB_HOST, DB_USER, DB_PASSWORD in .env
- Ensure MySQL is running
- Verify database and user exist

### Can't log in
- Check AUTH_USERNAME and AUTH_PASSWORD in .env
- AUTH_PASSWORD should be MD5 hash of your password
- Generate MD5: `echo -n "yourpassword" | md5sum`

### Permission errors
- Ensure web server has read access to all files
- Check Docker volume permissions if using containers

## License

This is a modernized version of the original phpblog application.
