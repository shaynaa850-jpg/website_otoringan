<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin TEFA</title>
    <link rel="stylesheet" type="text/css" href="../style/admin.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-left">Admin Panel</div>
    <div class="nav-right">
        <a href="dashboard.php">Dashboard</a>
        <a href="tentang_kami_admin.php">Tentang Kami</a>
        <a href="kelola_layanan.php">Layanan</a>
        <a href="kelola_galeri.php">Galeri</a>
        <a href="kelola_informasi.php">Informasi</a>
        
        <a href="logout.php" class="logout">logout</a>
    </div>
</nav>

<div class="container">
