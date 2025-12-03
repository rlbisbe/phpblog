<?php

require_once __DIR__ . '/vendor/autoload.php';

use PhpBlog\Auth;

$auth = new Auth();
$logged = false;

if (isset($_POST['user']) && isset($_POST['password'])) {
    $logged = $auth->login($_POST['user'], $_POST['password']);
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