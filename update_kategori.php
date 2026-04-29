<?php
require 'koneksi.php';
$id = $_POST['id'];
$nama = htmlspecialchars($_POST['nama_kategori']);
$ket = htmlspecialchars($_POST['keterangan']);

$stmt = $conn->prepare("UPDATE kategori_artikel SET nama_kategori = ?, keterangan = ? WHERE id = ?");
$stmt->bind_param("ssi", $nama, $ket, $id);
if($stmt->execute()) echo json_encode(["status" => "success"]);
?>