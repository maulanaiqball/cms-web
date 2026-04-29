<?php
require 'koneksi.php';
$id = $_POST['id'];

// Ambil nama file gambar untuk dihapus dari server [cite: 107]
$stmt = $conn->prepare("SELECT gambar FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("DELETE FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);
if($stmt->execute()){
    if($row['gambar'] != '' && file_exists('uploads_artikel/' . $row['gambar'])){
        unlink('uploads_artikel/' . $row['gambar']); // Menghapus file fisik [cite: 107]
    }
    echo json_encode(["status" => "success"]);
}
?>