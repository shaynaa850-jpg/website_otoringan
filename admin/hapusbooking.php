<?php
include '../pengaturan/koneksi.php';

// CEK ADA ID ATAU NGGA
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan'); window.location='tampilbooking_admin.php';</script>";
    exit;
}

$id = $_GET['id'];

// HAPUS DATA
$hapus = mysqli_query($koneksi, "DELETE FROM booking_user WHERE id_booking='$id'");

// CEK BERHASIL / GAGAL
if ($hapus) {
    echo "<script>alert('Booking berhasil dihapus'); window.location='tampilbooking_admin.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data'); window.location='tampilbooking_admin.php';</script>";
}
?>