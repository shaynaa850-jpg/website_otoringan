<?php
session_start();
include '../pengaturan/koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil total data
$q_tentang = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) AS total FROM tentang_kami"));

$q_fasilitas = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) AS total FROM fasilitas"));

$q_prestasi = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) AS total FROM prestasi"));

$q_booking = mysqli_fetch_assoc(mysqli_query($koneksi,
"SELECT COUNT(*) AS total FROM booking_user"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin TEFA</title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#D3E6E2;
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

.topbar{
    margin-left:260px;
    padding:20px;
}

.content{
    margin-left:260px;
    padding:20px;
}

.container{
    margin-left:260px;
    padding:20px;
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.card{
    background:white;
    width:220px;
    padding:25px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 3px 8px rgba(0,0,0,0.1);
}

.card h3{
    margin-bottom:15px;
}

.card p{
    font-size:35px;
    font-weight:bold;
    color:#2c5e4e;
}

.chartbox{
    margin-left:280px;
    margin-right:20px;
    margin-top:20px;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 3px 8px rgba(0,0,0,0.1);
}

</style>

</head>
<body>

<div class="sidebar">
    <h3>Otoringan</h3>

    <a href="dashboard.php" class="active">Admin</a>
    <a href="tentang_kami_admin.php">Tentang Kami</a>
    <a href="tampilfasilitas_admin.php">Fasilitas</a>
    <a href="tampilprestasi_admin.php">Prestasi</a>
    <a href="tampilbooking_admin.php">Booking</a>
    <a href="logout.php">Logout</a>
</div>

<div class="topbar">
    <h2>
        <i class="fa-solid fa-wrench"></i>
        Dashboard Admin TEFA
    </h2>
</div>

<div class="container">

    <div class="card">
        <h3>Total Tentang Kami</h3>
        <p><?= $q_tentang['total']; ?></p>
    </div>

    <div class="card">
        <h3>Total Fasilitas</h3>
        <p><?= $q_fasilitas['total']; ?></p>
    </div>

    <div class="card">
        <h3>Total Prestasi</h3>
        <p><?= $q_prestasi['total']; ?></p>
    </div>

    <div class="card">
        <h3>Total Booking</h3>
        <p><?= $q_booking['total']; ?></p>
    </div>

</div>

<div class="chartbox">
    <canvas id="myChart"></canvas>
</div>

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'bar',

    data: {
        labels: [
            'Tentang Kami',
            'Fasilitas',
            'Prestasi',
            'Booking'
        ],

        datasets: [{
            label: 'Total Data',
            data: [
                <?= $q_tentang['total']; ?>,
                <?= $q_fasilitas['total']; ?>,
                <?= $q_prestasi['total']; ?>,
                <?= $q_booking['total']; ?>
            ],

            borderWidth: 1
        }]
    },

    options: {
        responsive:true,

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

</script>

</body>
</html>