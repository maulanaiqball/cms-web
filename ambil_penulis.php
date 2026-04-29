<?php
require 'koneksi.php';
$result = $conn->query("SELECT id, nama_depan, nama_belakang, user_name, foto, password FROM penulis ORDER BY id DESC");
$data = [];
while ($row = $result->fetch_assoc()) { $data[] = $row; }
echo json_encode($data);
?>