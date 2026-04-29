<?php
require 'koneksi.php';
$id = $_POST['id'];
try {
    $stmt = $conn->prepare("DELETE FROM penulis WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) echo json_encode(["status" => "success"]);
} catch (mysqli_sql_exception $e) {
    echo json_encode(["status" => "error", "message" => "Penulis tidak dapat dihapus karena masih memiliki artikel."]); // Restriksi hapus [cite: 82]
}
?>