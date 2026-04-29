<?php
require 'koneksi.php';
$id = $_POST['id'];
$judul = htmlspecialchars($_POST['judul']);
$id_penulis = $_POST['id_penulis'];
$id_kategori = $_POST['id_kategori'];
$isi = htmlspecialchars($_POST['isi']);

$old_stmt = $conn->prepare("SELECT gambar FROM artikel WHERE id = ?");
$old_stmt->bind_param("i", $id);
$old_stmt->execute();
$gambar = $old_stmt->get_result()->fetch_assoc()['gambar'];

if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['gambar']['tmp_name']);
    if(in_array($mime, ['image/jpeg', 'image/png']) && $_FILES['gambar']['size'] <= 2000000){
        // Hapus gambar lama jika ada
        if($gambar != '' && file_exists('uploads_artikel/' . $gambar)) {
            unlink('uploads_artikel/' . $gambar);
        }
        $gambar = time() . '_' . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads_artikel/' . $gambar);
    }
    finfo_close($finfo);
}

$stmt = $conn->prepare("UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?");
$stmt->bind_param("iisssi", $id_penulis, $id_kategori, $judul, $isi, $gambar, $id);
if($stmt->execute()) echo json_encode(["status" => "success"]);
?>