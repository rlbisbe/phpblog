<?php include_once "backend.php"; ?>
<html>
<head>
</head>
<body>
<h1><?php the_title(); ?></h1>
<h2><?php echo htmlspecialchars($system, ENT_QUOTES, 'UTF-8'); ?></h2>
<?php
foreach ($posts as $post) {
    echo "<h1>" . htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') . "</h1>";
    echo "<p>" . htmlspecialchars($post['text'], ENT_QUOTES, 'UTF-8') . "</p>";
}
?>
<h3>Meta</h3>
<?php if (!isset($_COOKIE['username'])): ?>
        <form action="login.php" method="post">
                <label for="user">User:</label> <input type="text" name="user"></input><br/>
                <label for="user">Password:</label> <input type="password" name="password"></input><br/>
                <input type="submit"/>
        </form>
<?php else : ?>
        
        <p>Logged in as <?php echo htmlspecialchars($_COOKIE['username'], ENT_QUOTES, 'UTF-8'); ?>. <a href="admin/index.php">Go to admin</a>
        </p>
<?php endif ?>

</body>