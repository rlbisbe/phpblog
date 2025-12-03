<?php

require_once __DIR__ . '/vendor/autoload.php';

use PhpBlog\Database;
use PhpBlog\Posts;

// Load configuration
$config = require __DIR__ . '/config/config.php';

// Initialize database connection
$db = Database::getInstance($config['database']);

// Initialize Posts service
$posts = new Posts($db);

// Get all posts
$result = $posts->getAll();

// App configuration
$system = $config['app']['subtitle'];

function the_title() {
    global $config;
    echo $config['app']['title'];
}

function add_new_post($title, $text) {
    global $posts;
    try {
        $posts->add($title, $text);
        echo "<p>Post added successfully!</p>";
        echo "<a href='index.php'>Go to admin</a>";
    } catch (\Exception $e) {
        echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<a href='index.php'>Go to admin</a>";
    }
}
