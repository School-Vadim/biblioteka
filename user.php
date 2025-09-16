<?php
session_start();
if ($_SESSION['role'] != 'user') { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Biblioteka</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/search.js"></script>
</head>
<body>
<div class="container">
    <a href="logout.php" class="btn logout">Wyloguj</a>
    <h2>Witaj, <?php echo $_SESSION['login']; ?>!</h2>

    <h3>Lista książek</h3>
    <div class="search-box">
        <input type="text" id="search" placeholder="Szukaj książki...">
        <button id="searchBtn">Szukaj</button>
    </div>
    <div id="book-results"></div>
</div>
</body>
</html>
