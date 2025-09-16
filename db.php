<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "biblioteka";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Błąd połączenia: " . $conn->connect_error);
}
?>
