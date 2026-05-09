<?php
session_start();
include '../pengaturan/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: tampilfasilitas_admin.php");
    exit;
}

$id = intval($_GET['id']); 


$query = mysqli_prepare($koneksi, "SELECT foto FROM fasilitas WHERE id_fasilitas = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);

if (mysqli_num_rows($result) === 0) {
    header("Location: tampilfasilitas_admin.php");
    exit;
}

$data = mysqli_fetch_assoc($result);


$delete = mysqli_prepare($koneksi, "DELETE FROM fasilitas WHERE id_fasilitas = ?");
mysqli_stmt_bind_param($delete, "i", $id);
mysqli_stmt_execute($delete);


$filepath = "../gambar/" . $data['foto'];
if (file_exists($filepath)) {
    unlink($filepath); 
}

header("Location: tampilfasilitas_admin.php");
exit;
?>
