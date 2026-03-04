<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratory 6</title>
    <link rel="stylesheet" href="resources/css/style.css">
</head>
<body>

    <?php 
    if (!empty($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'];
        $text = $_SESSION['flash']['text'];

        echo "<div class='msg-" . htmlspecialchars($type) . "'>" .htmlspecialchars($text) . "</div>";
        unset($_SESSION['flash']);
    }
    ?>

    <?php
    if (empty($_SESSION['user'])) ;
    ?>

    <div class="container">
        <h2>Registration</h2>
        <form action="code.php" method="POST">
            <input type="hidden" name="action" value="register">

            <label for="username">Username</label>
            <input type="text" name="username" required>

            <label for="password">Password</label>
            <input type="password" name="password" required>

            <button type="submit">Register</button>
        </form>
    </div>

    <div class="container">
        <h2>Log in</h2>
        <form action="code.php" method="POST">
            <input type="hidden" name="action" value="login">

            <label for="username">Username</label>
            <input type="text" name="username" required>
            
            <label for="password">Password</label>
            <input type="password" name="password" required>
            <button type="submit">Log in</button>
        </form>
    </div>
</body>
</html>
