<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Zaloguj się</h2>
    <form action="login.php" method="POST">
        <label>Login:</label>
        <input type="text" name="login" required>
        <label>Hasło:</label>
        <input type="password" name="password" required>
        <button type="submit">Zaloguj</button>
    </form>
</div>
</body>
</html>
