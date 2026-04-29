<?php
require 'koneksi.php';
$nama = htmlspecialchars($_POST['nama_kategori']); // Sanitasi output [cite: 117]
$ket = htmlspecialchars($_POST['keterangan']);

$stmt = $conn->prepare("INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)"); // Prepared statements 
$stmt->bind_param("ss", $nama, $ket);
if($stmt->execute()) echo json_encode(["status" => "success"]);
else echo json_encode(["status" => "error", "message" => $stmt->error]);
?>