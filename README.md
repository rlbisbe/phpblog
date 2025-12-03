# PHPBlog Express.js Version

This is a complete JavaScript/Express.js implementation of the phpblog application, replicating all functionality from the original PHP version.

## Features

- Express.js server with full routing
- MySQL database integration using mysql2
- Cookie-based authentication
- EJS template engine for views
- All routes and functionality from the original PHP application

## Prerequisites

- Node.js (v14 or higher)
- MySQL server running on localhost
- Database 'blog' with table 'posts' (title, text columns)

## Installation

```bash
npm install
```

## Configuration

The application connects to MySQL with the following credentials (matching the original PHP app):
- Host: localhost
- User: root
- Password: macbook
- Database: blog
- Table: posts

## Database Setup

Create the database and table if not already present:

```sql
CREATE DATABASE IF NOT EXISTS blog;
USE blog;
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    text TEXT NOT NULL
);
```

## Running the Application

```bash
npm start
```

The server will start on http://localhost:3000

## Routes

- `GET /` - Main blog page displaying all posts with login form
- `POST /login` - Login handler (username: roberto, password: password)
- `GET /logout` - Logout and clear session
- `GET /admin` - Admin panel to view all posts (requires authentication)
- `GET /admin/new_post` - Form to create new post (requires authentication)
- `POST /admin/add_new_post` - Handler to add new post (requires authentication)

## Authentication

- Username: `roberto`
- Password: `password` (MD5 hash: 3bc2e28ca8940090c3d80c851784a5d5)
- Uses cookie-based authentication matching the original PHP implementation

## Project Structure

```
phpblog/
├── app.js                      # Main Express application
├── db.js                       # Database layer (MySQL connection and queries)
├── package.json                # Node.js dependencies
├── views/                      # EJS templates
│   ├── index.ejs              # Main blog page
│   ├── login.ejs              # Login result page
│   ├── logout.ejs             # Logout confirmation page
│   └── admin/
│       ├── index.ejs          # Admin panel
│       ├── new_post.ejs       # New post form
│       └── add_new_post.ejs   # Post creation result
└── [PHP files]                 # Original PHP implementation
```

## Key Implementation Details

### Backend Functions (db.js)
- `init(callback)` - Fetches all posts from the database
- `addNewPost(title, text, callback)` - Inserts a new post into the database

### Middleware
- `requireAuth` - Protects admin routes by checking for username cookie
- `body-parser` - Parses form data
- `cookie-parser` - Handles cookie parsing and setting

### Views
All EJS templates replicate the exact HTML structure and behavior of the original PHP pages.
