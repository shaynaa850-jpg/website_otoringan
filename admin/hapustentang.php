<?php
include '../pengaturan/koneksi.php';

$id = $_GET['id'];

// ambil data foto dulu
$data = mysqli_query($koneksi, "SELECT * FROM tentang_kami WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

// hapus foto dari folder upload
if($d['foto'] != ""){
    unlink("../upload/" . $d['foto']);
}

// hapus data dari database
mysqli_query($koneksi, "DELETE FROM tentang_kami WHERE id='$id'");

// kbalik ke halaman admin
header("Location: tentang_kami_admin.php");
exit;
?>