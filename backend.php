<?php

require_once __DIR__ . '/vendor/autoload.php';

use PhpBlog\Config;
use PhpBlog\Database;
use PhpBlog\Post;
use PhpBlog\Auth;

// Initialize configuration
$config = Config::getInstance();

// Initialize Post model
$postModel = new Post();

// Get all posts
try {
    $posts = $postModel->getAllPosts();
} catch (Exception $e) {
    error_log($e->getMessage());
    $posts = [];
}

// Application settings
$system = $config->get('APP_SUBTITLE', 'Subtitulo de la aplicacion');
$appTitle = $config->get('APP_TITLE', 'Titulo de la aplicacion');

function the_title()
{
    global $appTitle;
    echo htmlspecialchars($appTitle, ENT_QUOTES, 'UTF-8');
}

function add_new_post($title, $text)
{
    try {
        $postModel = new Post();
        $postModel->addPost($title, $text);
        echo "<p>Post added successfully!</p>";
        echo "<a href='index.php'>Go to home</a> | <a href='index.php'>Go to admin</a>";
    } catch (Exception $e) {
        error_log($e->getMessage());
        echo "<p>Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<a href='new_post.php'>Try again</a>";
    }
}
