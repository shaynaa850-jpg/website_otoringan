<?php
session_start();
include '../pengaturan/koneksi.php';

$id = $_POST['id'];
$sejarah = $_POST['sejarah'];
$keunggulan = $_POST['keunggulan'];


// cek upload foto
if ($_FILES['foto']['name'] != "") {

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp, "../upload/" . $foto);

    mysqli_query($koneksi, "
        UPDATE tentang_kami 
        SET sejarah='$sejarah',
            keunggulan='$keunggulan',
            foto='$foto'
        WHERE id='$id'
    ");

} else {

    mysqli_query($koneksi, "
        UPDATE tentang_kami 
        SET sejarah='$sejarah',
            keunggulan='$keunggulan'
        WHERE id='$id'
    ");
}

header("Location: tentang_kami_admin.php");
exit;
?>