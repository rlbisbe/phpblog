const express = require('express');
const bodyParser = require('body-parser');
const cookieParser = require('cookie-parser');
const crypto = require('crypto');
const db = require('./db');

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(bodyParser.urlencoded({ extended: true }));
app.use(cookieParser());
app.set('view engine', 'ejs');
app.set('views', './views');

// Global variables and functions
const system = "Subtitulo de la aplicacion";

function theTitle() {
    return "Titulo de la aplicacion";
}

// Authentication middleware
function requireAuth(req, res, next) {
    if (!req.cookies.username) {
        res.send("You shouldn't be here");
    } else {
        next();
    }
}

// Routes

// Main blog page
app.get('/', (req, res) => {
    db.init((error, posts) => {
        if (error) {
            res.status(500).send('Database error');
            return;
        }
        res.render('index', {
            title: theTitle(),
            system: system,
            posts: posts,
            username: req.cookies.username
        });
    });
});

// Login page (POST)
app.post('/login', (req, res) => {
    const username = "roberto";
    const password = "3bc2e28ca8940090c3d80c851784a5d5"; // MD5 of "password"
    
    const userInput = req.body.user;
    const passwordInput = req.body.password;
    const passwordHash = crypto.createHash('md5').update(passwordInput).digest('hex');
    
    let logged = false;
    if (userInput === username && passwordHash === password) {
        logged = true;
        res.cookie('username', 'roberto');
    }
    
    res.render('login', { logged: logged });
});

// Logout page
app.get('/logout', (req, res) => {
    res.clearCookie('username');
    res.render('logout');
});

// Admin panel - list all posts
app.get('/admin', requireAuth, (req, res) => {
    db.init((error, posts) => {
        if (error) {
            res.status(500).send('Database error');
            return;
        }
        res.render('admin/index', {
            username: req.cookies.username,
            posts: posts
        });
    });
});

// New post form
app.get('/admin/new_post', requireAuth, (req, res) => {
    res.render('admin/new_post');
});

// Add new post handler
app.post('/admin/add_new_post', requireAuth, (req, res) => {
    const title = req.body.title;
    const text = req.body.text;
    
    db.addNewPost(title, text, (error, results) => {
        res.render('admin/add_new_post', {
            title: title,
            text: text,
            error: error
        });
    });
});

// Start server
app.listen(PORT, () => {
    console.log(`Server is running on http://localhost:${PORT}`);
});
