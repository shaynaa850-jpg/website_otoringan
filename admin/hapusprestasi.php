<?php
session_start();
include '../pengaturan/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: tampilprestasi_admin.php");
    exit;
}

$id = intval($_GET['id']);

$q = mysqli_prepare($koneksi, "SELECT foto FROM prestasi WHERE id_prestasi=?");
mysqli_stmt_bind_param($q, "i", $id);
mysqli_stmt_execute($q);
$res = mysqli_stmt_get_result($q);

if (mysqli_num_rows($res) === 0) {
    header("Location: tampilprestasi_admin.php");
    exit;
}

$data = mysqli_fetch_assoc($res);

// hapus database
$del = mysqli_prepare($koneksi, "DELETE FROM prestasi WHERE id_prestasi=?");
mysqli_stmt_bind_param($del, "i", $id);
mysqli_stmt_execute($del);

// hapus foto
$path = "../gambar/".$data['foto'];
if (file_exists($path)) unlink($path);

header("Location: tampilprestasi_admin.php");
exit;
?>
