<?php
session_start();

// Load configuration
$config = require __DIR__ . '/config/config.php';

$logged = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user']) && isset($_POST['password'])) {
        $username = $config['auth']['username'];
        $password = $config['auth']['password'];
                
        if (($_POST['user'] === $username) && (MD5($_POST['password']) === $password)) {
                $logged = true;
                $_SESSION['username'] = $username;
                $_SESSION['logged_in'] = true;
        }
}
?>
<html>
<head>
</head>
<body>
        <?php if ($logged === true) {?>
                <h1>Logged in</h1>
                <a href="admin/index.php">Go to admin</a>
        <?php } else { ?>
                <h1>Login error</h1>
                <a href="index.php">Go back</a>
        <?php } ?>
</body>