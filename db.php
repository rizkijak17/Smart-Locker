<?php
$host = "localhost";
$user = "iki";        // user DB kamu
$pass = "asdasdasd";  // password DB kamu
$db   = "smartlocker";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

