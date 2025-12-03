<?php

include_once "../backend.php";

if (!isset($_COOKIE['username'])) {
        echo "You shouldn't be here";
        exit;
}

if (!isset($_POST['title']) || !isset($_POST['text'])) {
        echo "Invalid request";
        exit;
}

$title = $_POST['title'];
$text = $_POST['text'];

add_new_post($title, $text);

?>