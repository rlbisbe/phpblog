<?php
if (!isset($_COOKIE['username'])) {
        echo "You shouldn't be here";
        exit;
}
?>
<html>
<head>
</head>
<body>
        <h1>New Post</h1>
        <form action="add_new_post.php" method="post">
                <label for="title">Title:</label> <input type="text" name="title" required></input><br/>
                <label for="text">Text:</label> <textarea name="text" rows="8" cols="40" required></textarea><br/>
                <input type="submit"/>
        </form>
        <a href="index.php">Back to admin</a>
</body>
</html>