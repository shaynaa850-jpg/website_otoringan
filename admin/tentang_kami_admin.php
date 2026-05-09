<?php
session_start();
include '../pengaturan/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM tentang_kami ORDER BY id DESC");
$cek = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tentang Kami Admin</title>

<style>
body{
    margin:0;
    background:#D3E6E2;
    font-family:Arial;
}

.sidebar{
    width:230px;
    background:#d8e9e5;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    padding-top:90px;
}

.sidebar h3{
    text-align:center;
    font-size:20px;
    margin-bottom:20px;
    font-weight:bold;
    color:#2c5e4e;
}

.sidebar a{
    display:block;
    padding:15px 20px;
    text-decoration:none;
    color:black;
    font-size:18px;
}

.sidebar a:hover,
.sidebar .active{
    background:#bcd7cf;
    border-left:5px solid #4a8f7b;
}

.content{
    margin-left:280px;
    margin-top:40px;
    background:white;
    width:75%;
    padding:20px;
    border-radius:8px;
}

.btn-tambah{
    background:#4CAF50;
    padding:10px 16px;
    color:white;
    text-decoration:none;
    border-radius:6px;
    float:right;
}

.item{
    display:flex;
    gap:20px;
    border-bottom:1px solid #ddd;
    padding-bottom:20px;
    margin-bottom:20px;
}

.item img{
    width:130px;
    height:130px;
    object-fit:cover;
    border-radius:8px;
}

.info{
    flex:1;
}

.aksi a{
    margin-right:10px;
    text-decoration:none;
}

.hapus{
    color:red;
}
</style>
</head>

<body>

<div class="sidebar">
    <h3>Otoringan</h3>
    <a href="dashboard.php">Admin</a>
    <a href="tentang_kami_admin.php" class="active">Tentang Kami</a>
    <a href="tampilfasilitas_admin.php">Fasilitas</a>
    <a href="tampilprestasi_admin.php">Prestasi</a>
    <a href="logout.php">Logout</a>
</div>

<div class="content">

    <h2>Tentang Kami</h2>

    <?php if($cek < 1) : ?>
    <a href="tambahtentang.php" class="btn-tambah">
        + Tambah Tentang
    </a>
    <?php endif; ?>

    <br><br><br>

<?php while($d = mysqli_fetch_assoc($query)) : ?>

<div class="item">

    <img src="../gambar/<?= $d['foto'] ?>">

    <div class="info">

        <h3>KEUNGGULAN</h3>
        <?= $d['keunggulan'] ?>

        <br><br>

        <h3>SEJARAH</h3>
        <?= $d['sejarah'] ?>

        <br><br>

        <div class="aksi">
            <a href="edittentang.php?id=<?= $d['id'] ?>">
                Edit
            </a>

            <a href="hapustentang.php?id=<?= $d['id'] ?>" 
               class="hapus"
               onclick="return confirm('Yakin hapus data?')">
               Hapus
            </a>
        </div>

    </div>

</div>

<?php endwhile; ?>

</div>

</body>
</html>