<?php 
session_start();
include_once "backend.php"; 
?>
<html>
<head>
</head>
<body>
<h1><?php the_title(); ?></h1>
<h2><?php echo $system?></h2>
<?php
foreach ($result as $row) {
    echo "<h1>" . htmlspecialchars($row['title']) . "</h1>";
    echo "<p>" . htmlspecialchars($row['text']) . "</p>";
}
?>
<h3>Meta</h3>
<?php if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true): ?>
        <form action="login.php" method="post">
                <label for="user">User:</label> <input type="text" name="user"></input><br/>
                <label for="password">Password:</label> <input type="password" name="password"></input><br/>
                <input type="submit"/>
        </form>
<?php else : ?>
        
        <p>Logged in as <?php echo htmlspecialchars($_SESSION['username']) . "." ?> <a href="admin/index.php">Go to admin</a>
        </p>
<?php endif ?>

</body>