<?php
session_start();
include '../pengaturan/koneksi.php';

// SEARCH
$keyword = isset($_GET['cari']) ? $_GET['cari'] : "";

if ($keyword != "") {
    $query = mysqli_query($koneksi, "
        SELECT * FROM booking_user 
        WHERE nama LIKE '%$keyword%' 
           OR service LIKE '%$keyword%'
           OR tanggal LIKE '%$keyword%'
    ");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM booking_user ORDER BY id_booking DESC");
}

if (!$query) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Booking</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #e5efe9;
}

/* SIDEBAR */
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

/* CONTENT */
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

/* SEARCH */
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

/* TABLE */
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
    text-align: center;
}

th {
    background: #4CAF50;
    color: white;
}


.btn-del {
    padding: 6px 12px;
    background: red;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
.btn-del:hover {
    background: darkred;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>Otoringan</h3>

    <a href="dashboard.php">Admin</a>
    <a href="tentang_kami_admin.php">Tentang Kami</a>
    <a href="tampilfasilitas_admin.php">Fasilitas</a>
    <a href="tampilprestasi_admin.php">Prestasi</a>
    <a href="tampilbooking_admin.php" class="active">Booking</a>
    <a href="logout.php">Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<h2>Kelola Booking</h2>

<form method="GET" class="search-box">
    <input type="text" name="cari" placeholder="Cari booking..." value="<?= $keyword ?>">
    <button type="submit" class="search-btn">Cari</button>
</form>

<br><br>

<table>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>No HP</th>
    <th>Tanggal</th>
    <th>Service</th>
    <th>Aksi</th>
</tr>

<?php 
$no = 1;
while ($row = mysqli_fetch_assoc($query)) : ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($row['nama']) ?></td>
    <td><?= htmlspecialchars($row['nomor']) ?></td>
    <td><?= htmlspecialchars($row['tanggal']) ?></td>
    <td><?= htmlspecialchars($row['service']) ?></td>

    <td>
        <a href="hapusbooking.php?id=<?= $row['id_booking'] ?>" 
           class="btn-del"
           onclick="return confirm('Yakin hapus booking ini?')">
           Hapus
        </a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>