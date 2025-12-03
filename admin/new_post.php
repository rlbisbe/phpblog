<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        echo "You shouldn't be here";
        echo "<br/><a href='../index.php'>Go to index</a>";
        exit;
}
?>
<html>
<head>
</head>
<body>
        <h1>New Post</h1>
        <form action="add_new_post.php" method="post">
                <label for="title">Title:</label> <input type="text" name="title"></input><br/>
                <label for="text">Text:</label> <textarea name="text" rows="8" cols="40"></textarea><br/>
                <input type="submit"/>
        </form>
</body>
</html>