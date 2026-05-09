<?php
include '../pengaturan/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM tentang_kami WHERE id='$id'");
$d = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $keunggulan = $_POST['keunggulan'];
    $sejarah = $_POST['sejarah'];

    // cek upload foto baru
    if($_FILES['foto']['name'] != ""){

        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "../upload/" . $foto);

        // hapus foto lama
        if($d['foto'] != ""){
            unlink("../upload/" . $d['foto']);
        }

        mysqli_query($koneksi, "
            UPDATE tentang_kami 
            SET keunggulan='$keunggulan',
                sejarah='$sejarah',
                foto='$foto'
            WHERE id='$id'
        ");

    } else {

        mysqli_query($koneksi, "
            UPDATE tentang_kami 
            SET keunggulan='$keunggulan',
                sejarah='$sejarah'
            WHERE id='$id'
        ");
    }

    header("Location: tentang_kami_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Tentang Kami</title>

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
    margin-bottom:20px;
    border:1px solid #cbdcd5;
    border-radius:8px;
    background:#f7fbfa;
    font-size:15px;
}

textarea{
    resize:none;
}

img{
    width:180px;
    border-radius:8px;
    margin-bottom:15px;
}

.btn{
    width:100%;
    padding:12px;
    background:#4a8f7b;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

.btn:hover{
    background:#3b7a68;
}

.btn-kembali{
    display:block;
    width:100%;
    padding:12px;
    background:gray;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
    text-decoration:none;
    text-align:center;
    margin-top:12px;
    box-sizing:border-box;
}

.btn-kembali:hover{
    background:#555;
}

</style>
</head>

<body>

<div class="container">

    <h2>Edit Tentang Kami</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Keunggulan</label>
        <textarea name="keunggulan" rows="5"><?= $d['keunggulan'] ?></textarea>

        <label>Sejarah</label>
        <textarea name="sejarah" rows="7"><?= $d['sejarah'] ?></textarea>

        <label>Foto Saat Ini</label><br>

        <img src="../upload/<?= $d['foto'] ?>">

        <br><br>

        <label>Ganti Foto</label>
        <input type="file" name="foto">

        <button type="submit" name="update" class="btn">
            Update Data
        </button>

        <a href="tentang_kami_admin.php" class="btn-kembali">
        Kembali
        </a>

    </form>


</div>

</body>
</html>