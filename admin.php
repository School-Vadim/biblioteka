<?php
session_start();
include "db.php";
if ($_SESSION['role'] != 'admin') { header("Location: index.php"); exit; }

if (isset($_POST['title'])) {
    $title = $_POST['title'];
    $author = $_POST['autor'];
    $year = $_POST['year'];
    $conn->query("INSERT INTO wolne_lektury_books (title, autor, year) VALUES ('$title','$author','$year')");
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Panel administratora</title>
</head>
<body>
    <h2>Panel administratora</h2>
    <a href="logout.php">Wyloguj</a>

    <h3>Dodaj książkę</h3>
    <form method="POST">
        <input type="text" name="title" placeholder="Tytuł" required><br>
        <input type="text" name="autor" placeholder="Autor" required><br>
        <input type="number" name="year" placeholder="Rok"><br>
        <button type="submit">Dodaj</button>
    </form>

    <h3>Lista książek</h3>
    <ul>
        <?php
        $res = $conn->query("SELECT * FROM wolne_lektury_books");
        while ($row = $res->fetch_assoc()) {
            echo "<li>{$row['title']} - {$row['autor']} ({$row['year']})</li>";
        }
        ?>
    </ul>
</body>
</html>
