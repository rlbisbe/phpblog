<?php

include_once "../backend.php";

if (!isset($_COOKIE['username'])) {
        echo "You shouldn't be here";
        exit;
}
?>

<html>
<head>
        
</head>
<body>
        <p>Welcome <?php echo htmlspecialchars($_COOKIE['username'], ENT_QUOTES, 'UTF-8'); ?> <a href='../index.php'>Go home</a></p>
        
        <h1>Listing posts</h1>
        <table border="0" cellspacing="5" cellpadding="5">
                <tr><th>Title</th><th>Actions</th></tr>
                <?php foreach ($posts as $post) {
                    echo "<tr><td>" . htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') . "</td><td><a href=''>Edit</a> | <a href=''>Delete</a></tr>";
                } ?>
        </table>
        <h1>Options</h1>
        <a href='new_post.php'>New post</a><br/>
        <a href='../logout.php'>Log out</a>
</body>