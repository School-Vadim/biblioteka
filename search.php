<?php
include "db.php";
$q = $_GET['q'] ?? '';

$sql = "SELECT title, autor, year FROM wolne_lektury_books WHERE title LIKE '%$q%'";
$result = $conn->query($sql);

$books = [];
while ($row = $result->fetch_assoc()) {
    $books[] = $row;
}

echo json_encode($books);
?>
