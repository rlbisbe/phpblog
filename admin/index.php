<?php
session_start();

include_once "../backend.php";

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
        <p>Welcome <?php echo htmlspecialchars($_SESSION['username']);?> <a href='../index.php'>Go home</a></p>
        
        <h1>Listing posts</h1>
        <table border="0" cellspacing="5" cellpadding="5">
                <tr><th>Title</th><th>Actions</th></tr>
                <?php foreach ($result as $row) {
                    echo "<tr><td>" . htmlspecialchars($row['title']) . "</td><td><a href=''>Edit</a> | <a href=''>Delete</a></tr>";
                } ?>
        </table>
        <h1>Options</h1>
        <a href='new_post.php'>New post</a><br/>
        <a href='../logout.php'>Log out</a>
</body>