<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "bookstore";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Грешка при връзката: " . $conn->connect_error);
}
?>
