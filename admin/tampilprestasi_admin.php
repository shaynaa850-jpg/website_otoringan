<?php
session_start();
include '../pengaturan/koneksi.php';


$query = mysqli_query($koneksi, "SELECT * FROM prestasi ORDER BY id_prestasi DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Prestasi Admin</title>
    <style>
        body {
            margin: 0;
            background: #D3E6E2;
            font-family: Arial;
        }

       
        .sidebar {
            width: 230px;
            background: #d8e9e5;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 90px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar h3 {
            text-align: center;
            font-size: 20px;
            margin-bottom: 20px;
            font-weight: bold;
            color: #2c5e4e;
        }

        .sidebar a {
            display: block;
            padding: 15px 20px;
            color: #000;
            font-size: 18px;
            text-decoration: none;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #bcd7cf;
            border-left: 5px solid #4a8f7b;
        }

      
        .content {
            margin-left: 280px;
            margin-top: 40px;
            background: white;
            width: 75%;
            padding: 20px;
            border-radius: 8px;
        }

        h2 { margin-bottom: 20px; }

        .btn-tambah {
            background: #4CAF50;
            padding: 9px 16px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            float: right;
            font-size: 14px;
        }

        .item {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 18px;
            border-bottom: 1px solid #ddd;
        }

        .item img {
            width: 90px;
            height: 90px;
            border-radius: 6px;
            object-fit: cover;
        }

        .info { font-size: 15px; }

        .aksi a {
            margin-right: 10px;
            text-decoration: none;
            color: blue;
        }
        .aksi a.hapus { color: red; }
    </style>
</head>

<body>


<div class="sidebar">
    <h3>Otoringan</h3>
    <a href="dashboard.php">Admin</a>
    <a href="tentang_kami_admin.php">Tentang Kami</a>
    <a href="tampilfasilitas_admin.php">Fasilitas</a>
    <a class="active" href="tampilprestasi_admin.php">Prestasi</a>
    <a href="tampilbooking_admin.php">Booking</a>
     <a href="logout.php">Logout</a>
</div>


<div class="content">
    <h2>Prestasi Siswa</h2>
    <a href="tambahprestasi.php" class="btn-tambah">+ Tambah Prestasi</a>
    <br><br><br>

<?php while ($row = mysqli_fetch_assoc($query)) : ?>
<div class="item">
    <img src="../gambar/<?= $row['foto'] ?>" alt="">
    <div class="info">
        <b><?= htmlspecialchars($row['nama_siswa']) ?></b><br>
        <?= htmlspecialchars($row['jurusan']) ?><br>
        <?= htmlspecialchars($row['tahun']) ?><br>
        <?= htmlspecialchars($row['deskripsi']) ?><br>

        <div class="aksi">
            <a href="editprestasi.php?id=<?= $row['id_prestasi'] ?>">Edit</a>
            <a href="hapusprestasi.php?id=<?= $row['id_prestasi'] ?>" class="hapus"
               onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
        </div>
    </div>
</div>
<?php endwhile; ?>

</div>

</body>
</html>
