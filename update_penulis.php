<?php
require 'koneksi.php';
$id = $_POST['id'];
$depan = htmlspecialchars($_POST['nama_depan']);
$belakang = htmlspecialchars($_POST['nama_belakang']);
$user = htmlspecialchars($_POST['user_name']);

// Ambil data lama
$old_stmt = $conn->prepare("SELECT foto, password FROM penulis WHERE id = ?");
$old_stmt->bind_param("i", $id);
$old_stmt->execute();
$old_data = $old_stmt->get_result()->fetch_assoc();

$pass = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_BCRYPT) : $old_data['password'];
$foto = $old_data['foto'];

if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $_FILES['foto']['tmp_name']);
    if(in_array($mime, ['image/jpeg', 'image/png']) && $_FILES['foto']['size'] <= 2000000){
        $foto = time() . '_' . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads_penulis/' . $foto);
    }
    finfo_close($finfo);
}

$stmt = $conn->prepare("UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=? WHERE id=?");
$stmt->bind_param("sssssi", $depan, $belakang, $user, $pass, $foto, $id);
if($stmt->execute()) echo json_encode(["status" => "success"]);
?>