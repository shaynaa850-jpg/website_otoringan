<?php
include 'pengaturan/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST["nama"];
    $nomor = $_POST["nomor"];
    $tanggal = $_POST["tanggal"];
    $service = $_POST["service"];
    $detail = $_POST["detail"];

   
    $cek = mysqli_query($koneksi, "
    SELECT COUNT(*) as total 
    FROM booking_user 
    WHERE DATE(tanggal) = '$tanggal'
    ");

    $data = mysqli_fetch_assoc($cek);

    if ($data['total'] >= 3) {
        echo "<script>alert('Booking penuh (maksimal 3 orang)!'); window.location='bookingg.php';</script>";
        exit;
    }

    mysqli_query($koneksi, "
    INSERT INTO booking_user (nama, nomor, tanggal, service, detail) 
    VALUES ('$nama','$nomor','$tanggal','$service','$detail')
    ");

    echo "<script>alert('Booking berhasil!'); window.location='bookingg.php';</script>";
}
?>