<?php
session_start();
include '../pengaturan/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM prestasi WHERE id_prestasi='$id'");
$data = mysqli_fetch_assoc($query);

if(isset($_POST['submit'])) {

    $nama = $_POST['nama_siswa'];
    $jurusan = $_POST['jurusan'];
    $tahun = $_POST['tahun'];
    $deskripsi = $_POST['deskripsi'];

    // cek upload foto baru
    if($_FILES['foto']['name'] != "") {

        $foto = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "../gambar/".$foto);

        mysqli_query($koneksi, "
            UPDATE prestasi SET
            nama_siswa='$nama',
            jurusan='$jurusan',
            tahun='$tahun',
            deskripsi='$deskripsi',
            foto='$foto'
            WHERE id_prestasi='$id'
        ");

    } else {

        mysqli_query($koneksi, "
            UPDATE prestasi SET
            nama_siswa='$nama',
            jurusan='$jurusan',
            tahun='$tahun',
            deskripsi='$deskripsi'
            WHERE id_prestasi='$id'
        ");
    }

    header("Location: tampilprestasi_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Prestasi</title>

    <style>
        body{
            font-family: Arial;
            background:#D3E6E2;
        }

        .box{
            width:500px;
            background:white;
            margin:40px auto;
            padding:25px;
            border-radius:10px;
        }

        input, textarea{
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

<h2>Edit Prestasi</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Nama Siswa</label>
    <input type="text" name="nama_siswa"
    value="<?= $data['nama_siswa']; ?>">

    <label>Jurusan</label>
    <input type="text" name="jurusan"
    value="<?= $data['jurusan']; ?>">

    <label>Tahun</label>
    <input type="text" name="tahun"
    value="<?= $data['tahun']; ?>">

    <label>Deskripsi</label>
    <textarea name="deskripsi"><?= $data['deskripsi']; ?></textarea>

    <label>Foto Lama</label><br>
    <img src="../gambar/<?= $data['foto']; ?>"><br>

    <label>Upload Foto Baru</label>
    <input type="file" name="foto">

    <button type="submit" name="submit">
        Simpan Perubahan
    </button>

    <a href="tampilprestasi_admin.php" class="btn-kembali">
    Kembali
    </a>

    

</form>

</div>

</body>
</html>