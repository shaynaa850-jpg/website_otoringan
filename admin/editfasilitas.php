<?php
session_start();
include '../pengaturan/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM fasilitas WHERE id_fasilitas='$id'");
$data = mysqli_fetch_assoc($query);

if(isset($_POST['submit'])) {

    $nama = $_POST['nama_fasilitas'];

    // cek upload foto baru
    if($_FILES['foto']['name'] != "") {

        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "../gambar/".$foto);

        mysqli_query($koneksi, "
            UPDATE fasilitas SET
            nama_fasilitas='$nama',
            foto='$foto'
            WHERE id_fasilitas='$id'
        ");

    } else {

        mysqli_query($koneksi, "
            UPDATE fasilitas SET
            nama_fasilitas='$nama'
            WHERE id_fasilitas='$id'
        ");
    }

    header("Location: tampilfasilitas_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Fasilitas</title>

<style>
    body{
        font-family: Arial;
        background:#e5efe9;
    }

    .box{
        width:500px;
        background:white;
        margin:40px auto;
        padding:25px;
        border-radius:10px;
    }

    input{
        width:100%;
        padding:10px;
        margin-bottom:15px;
    }

    button{
        background:#4CAF50;
        color:white;
        border:none;
        padding:10px 15px;
        border-radius:5px;
        cursor:pointer;
    }

    img{
        width:120px;
        margin-bottom:15px;
        border-radius:6px;
    }

    .btn-kembali{
        background: gray;
        color: white;
        padding: 10px 15px;
        border-radius: 5px;
        text-decoration: none;
        margin-left: 10px;
    }

    .btn-kembali:hover{
        background: #555;
    }
</style>

</head>
<body>

<div class="box">

<h2>Edit Fasilitas</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Nama Fasilitas</label>
    <input type="text" name="nama_fasilitas"
    value="<?= $data['nama_fasilitas']; ?>">

    <label>Foto Lama</label><br>
    <img src="../gambar/<?= $data['foto']; ?>"><br>

    <label>Upload Foto Baru</label>
    <input type="file" name="foto">

    <button type="submit" name="submit">
        Simpan Perubahan
    </button>

    <a href="tampilfasilitas_admin.php" class="btn-kembali">
        Kembali
    </a>

</form>

</div>

</body>
</html>