<?php
require 'koneksi.php';
$id = $_POST['id'];
// Constraint restrict akan membatalkan hapus jika ada artikel terkait otomatis [cite: 52, 112]
try {
    $stmt = $conn->prepare("DELETE FROM kategori_artikel WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) echo json_encode(["status" => "success"]);
} catch (mysqli_sql_exception $e) {
    echo json_encode(["status" => "error", "message" => "Kategori tidak dapat dihapus karena masih memiliki artikel."]);
}
?>