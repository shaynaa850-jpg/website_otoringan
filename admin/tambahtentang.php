<?php
session_start();
include '../pengaturan/koneksi.php';

// cek apakah data sudah ada
$cek = mysqli_query($koneksi, "SELECT * FROM tentang_kami");

if(mysqli_num_rows($cek) > 0){
    header("Location: tentang_kami_admin.php");
    exit;
}

if(isset($_POST['simpan'])){

    $sejarah = $_POST['sejarah'];
    $keunggulan = $_POST['keunggulan'];

    // upload foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp, "../upload/" . $foto);

    mysqli_query($koneksi, "
        INSERT INTO tentang_kami
        (sejarah, keunggulan, foto)
        VALUES
        ('$sejarah', '$keunggulan', '$foto')
    ");

    header("Location: tentang_kami_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tentang Kami</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#D3EDE4;
    display:flex;
    justify-content:center;
    padding-top:40px;
}

.container{
    background:white;
    width:600px;
    padding:30px;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#2c5e4e;
    margin-bottom:25px;
}

label{
    font-weight:bold;
    color:#2c5e4e;
}

textarea,
input[type=file]{
    width:95%;
    padding:12px;
    margin-top:5px;
    margin-bottom:18px;
    border:1px solid #cbdcd5;
    border-radius:8px;
    background:#f7fbfa;
    font-size:15px;
}

textarea{
    resize:none;
}

.btn{
    width:100%;
    padding:12px;
    background:#4a8f7b;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

.btn:hover{
    background:#3b7a68;
}

.btn-kembali{
    display:block;
    text-align:center;
    margin-top:15px;
    background:#888;
    color:white;
    padding:10px;
    border-radius:8px;
    text-decoration:none;
}

.btn-kembali:hover{
    background:#666;
}
</style>

</head>

<body>

<div class="container">

    <h2>Tambah Tentang Kami</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Keunggulan</label>
        <textarea name="keunggulan" rows="6" required></textarea>

        <label>Sejarah</label>
        <textarea name="sejarah" rows="6" required></textarea>

        <label>Foto</label>
        <input type="file" name="foto" required>

        <button type="submit" name="simpan" class="btn">
            Simpan
        </button>

    </form>

    <a href="tentang_kami_admin.php" class="btn-kembali">
        Kembali
    </a>

</div>

</body>
</html>