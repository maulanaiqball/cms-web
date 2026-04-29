<?php
$host = "localhost";
$user = "root";
$pass = ""; // Sesuaikan jika ada password XAMPP
$db   = "db_blog";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>