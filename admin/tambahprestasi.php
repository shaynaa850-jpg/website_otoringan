<?php
include '../pengaturan/koneksi.php';

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $tahun = $_POST['tahun'];
    $deskripsi = $_POST['deskripsi'];

    // Upload foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $folder = '../gambar/';

    move_uploaded_file($tmp, $folder.$foto);

    mysqli_query($koneksi, "INSERT INTO prestasi (nama_siswa, jurusan, tahun, deskripsi, foto) 
                            VALUES ('$nama', '$jurusan', '$tahun', '$deskripsi', '$foto')");

    header("Location: tampilprestasi_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Prestasi</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #D3EDE4; 
            display: flex;
            justify-content: center;
            padding-top: 40px;
        }

        .container {
            background: white;
            width: 550px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2c5e4e;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
            color: #2c5e4e;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 95%;
            padding: 12px;
            margin-top: 5px;
            margin-bottom: 18px;
            border: 1px solid #cbdcd5;
            border-radius: 8px;
            background: #f7fbfa;
            outline: none;
            transition: 0.3s;
            font-size: 15px;
        }

        input:focus,
        textarea:focus {
            border-color: #4a8f7b;
        }

        textarea {
            height: 90px;
            resize: vertical;
        }

        .btn {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            background: #4a8f7b;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #3b7a68;
        }


        .btn-kembali {
    display: block;
    width: 100%;
    padding: 12px;
    margin-top: 12px;
    font-size: 16px;
    background: #95a5a6;
    color: white;
    text-align: center;
    text-decoration: none;
    border-radius: 8px;
    transition: 0.3s;
}

.btn-kembali:hover {
    background: #7f8c8d;
}

    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Prestasi</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Nama Siswa:</label>
        <input type="text" name="nama" required>

        <label>Jurusan:</label>
        <input type="text" name="jurusan" required>

        <label>Tahun:</label>
        <input type="number" name="tahun" required>

        <label>Deskripsi:</label>
        <textarea name="deskripsi" required></textarea>

        <label>Foto:</label>
        <input type="file" name="foto" required>

        <button type="submit" class="btn" name="simpan">Simpan</button>
    </form>

    <a href="tampilprestasi_admin.php" class="btn-kembali">Kembali</a>

</div>

</body>
</html>
