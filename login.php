<?php
session_start();
include "db.php";

$login = $_POST['login'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE login='$login' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    $_SESSION['login'] = $user['login'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] == 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: user.php");
    }
} else {
    echo "Błędny login lub hasło!";
}
?>
