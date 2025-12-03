<?php

require_once __DIR__ . '/vendor/autoload.php';

use PhpBlog\Auth;

$auth = new Auth();
$auth->logout();

?>
<html>
<head>
</head>
<body>
        <h1>You have been succesfully logged out</h1>
        <a href="index.php">Go to index</a>
</body>