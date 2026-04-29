<?php
require 'koneksi.php';
$depan = htmlspecialchars($_POST['nama_depan']);
$belakang = htmlspecialchars($_POST['nama_belakang']);
$user = htmlspecialchars($_POST['user_name']);
$pass = password_hash($_POST['password'], PASSWORD_BCRYPT); // Hash password BCRYPT [cite: 80]
$foto = 'default.png'; // Default gambar siluet 

if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
    $finfo = finfo_open(FILEINFO_MIME_TYPE); // Validasi finfo [cite: 115]
    $mime = finfo_file($finfo, $_FILES['foto']['tmp_name']);
    $size = $_FILES['foto']['size'];
    
    if(in_array($mime, ['image/jpeg', 'image/png']) && $size <= 2000000){ // Max 2MB [cite: 116]
        $foto = time() . '_' . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads_penulis/' . $foto);
    }
    finfo_close($finfo);
}

$stmt = $conn->prepare("INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $depan, $belakang, $user, $pass, $foto);
if($stmt->execute()) echo json_encode(["status" => "success"]);
?>