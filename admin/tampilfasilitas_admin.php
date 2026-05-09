<?php
session_start();
include '../pengaturan/koneksi.php';

// Ambil keyword pencarian
$keyword = isset($_GET['cari']) ? $_GET['cari'] : "";

// Selalu buat query supaya TIDAK NULL
if ($keyword != "") {
    $query = mysqli_query($koneksi, "SELECT * FROM fasilitas WHERE nama_fasilitas LIKE '%$keyword%'");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM fasilitas");
}

// Cek query error
if (!$query) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fasilitas Admin</title>

<style>
    body {
        margin: 0;
        font-family: Arial;
        background: #e5efe9;
    }

    /* === SIDEBAR (SAMA PERSIS DENGAN DASHBOARD) === */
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

    /* === CONTENT AREA === */
    .content {
        margin-left: 260px;
        margin-top: 40px;
        padding: 25px;
    }

    h2 {
        background: #4CAF50;
        padding: 15px;
        color: white;
        display: inline-block;
        border-radius: 8px;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        background: white;
        border-radius: 6px;
        overflow: hidden;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 10px;
    }

    th {
        background: #4CAF50;
        color: white;
    }

    img {
        width: 80px;
        border-radius: 6px;
    }

    .btn {
        padding: 8px 15px;
        background: #4CAF50;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
    }

    .btn:hover { background: #45a049; }

    .btn-del {
        background: #e74c3c;
    }
    .btn-del:hover {
        background: #c0392b;
    }

    .btn-tambah {
        display: inline-block;
        background: #3498db;
        padding: 10px 18px;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        margin-top: 10px;
    }
    .btn-tambah:hover {
        background: #2980b9;
    }

    .search-box input {
        padding: 8px;
        width: 250px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .search-btn {
        padding: 8px 15px;
        border: none;
        background: #4CAF50;
        color: white;
        border-radius: 6px;
        cursor: pointer;
    }
    .search-btn:hover {
        background: #45a049;
    }
</style>

</head>
<body>

<!-- SIDEBAR FIX -->
<div class="sidebar">
    <h3>Otoringan</h3>

    <a href="dashboard.php">Admin</a>
    <a href="tentang_kami_admin.php">Tentang Kami</a>
    <a href="tampilfasilitas_admin.php" class="active">Fasilitas</a>
    <a href="tampilprestasi_admin.php">Prestasi</a>
    <a href="tampilbooking_admin.php">Booking</a>
    <a href="logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

    <h2>Kelola Fasilitas</h2>

    <form method="GET" class="search-box">
        <input type="text" name="cari" placeholder="Cari fasilitas..." value="<?= $keyword ?>">
        <button type="submit" class="search-btn">Cari</button>
    </form>

    <br>
    <a href="tambahfasilitass.php" class="btn-tambah">+ Tambah Fasilitas</a>
    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Fasilitas</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>

        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($query)) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_fasilitas']) ?></td>
            <td><img src="../gambar/<?= $row['foto'] ?>"></td>
            <td>
                <a href="editfasilitas.php?id=<?= $row['id_fasilitas'] ?>" class="btn">Edit</a>
                <a href="hapusfasilitas.php?id=<?= $row['id_fasilitas'] ?>" class="btn btn-del"
                onclick="return confirm('Yakin hapus fasilitas ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>
