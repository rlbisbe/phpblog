<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        echo "You shouldn't be here";
        echo "<br/><a href='../index.php'>Go to index</a>";
        exit;
}

include_once "../backend.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title']) && isset($_POST['text'])) {
        $title = $_POST['title'];
        $text = $_POST['text'];

        add_new_post($title, $text);
} else {
        echo "Invalid request";
}
?>