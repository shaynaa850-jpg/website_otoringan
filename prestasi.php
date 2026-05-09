<?php
include 'pengaturan/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM prestasi ORDER BY id_prestasi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prestasi Siswa TKR</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
    }

    
    header {
      padding: 15px 30px;
      background: #4ea3b6;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 22px;
      font-weight: bold;
    }

    .logo img {
      width: 40px;
    }

    .main-nav {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 15px;
    }

    .main-nav .nav-link {
      position: relative;
      padding: 8px 14px;
      text-decoration: none;
      color: black;
      font-weight: bold;
      z-index: 2;
    }

    .main-nav .nav-indicator {
      position: absolute;
      bottom: 4px;
      height: 28px;
      background: yellow;
      border-radius: 6px;
      z-index: 1;
      transition: all 0.3s ease;
    }

    
    .main-nav .nav-link.active {
      background: yellow;
      border-radius: 6px;
    }

    .user-icon img {
      width: 50px;
      cursor: pointer;
      border-radius: 50%;
    }

   
    .hero {
        background-image: url('gambar/bengkel.png'); 
    background-size: cover;
    background-position: center;
    width: 100%;
    height: 480px;

    display: flex;
    flex-direction: column;
    justify-content: center;

    padding-left: 40px;
    box-sizing: border-box; 
    overflow: hidden;
    }

    .hero h1 {
        font-size: 70px;
        font-weight: 900;
        color: #d8e449;  
        margin: 0;
        line-height: 70px;
        text-shadow: 2px 2px 4px black;
    }

    .hero p {
        font-size: 26px;
        font-weight: bold;
        color: rgb(232, 255, 239);
        margin-top: 40px;
        text-shadow: 2px 2px 4px black;
    }

   
    .prestasi-section {
        background-color: #0b6b75;
        padding: 40px 0;
        display: flex;
        justify-content: center;
        gap: 40px;
        flex-wrap: wrap;
    }

    .card {
        width: 330px;
        background: white;
        border: 15px solid #0b6b75;
        padding: 20px;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .card img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }

    .card h2 {
        font-size: 24px;
        font-weight: 900;
        margin: 20px 0 10px;
    }

    .card .tanggal {
        font-size: 20px;
        margin: 5px 0;
        font-weight: 500;
    }

    .card .nama {
        font-size: 22px;
        font-weight: 900;
        margin-top: 15px;
    }

    .hidden-card{
        display: none;
    }
</style>
</head>

<body>


<header>
  <div class="logo">
    <img src="gambar/logo.png" alt="Logo">
    OtoRingan
  </div>

  <nav class="main-nav">
    <a href="index.php" class="nav-link">Home</a>
    <a href="tentang_kami.php" class="nav-link">Tentang Kami</a>
    <a href="fasilitas_lainnya.php" class="nav-link">Fasilitas</a>
    <a href="prestasi.php" class="nav-link active">Prestasi</a>
    <a href="hubungi_kami.html" class="nav-link">Hubungi Kami</a>

    <span class="nav-indicator"></span>
  </nav>

  <div class="user-icon">
    <img src="gambar/user-icon.png" alt="User">
  </div>
</header>


<div class="hero">
    <h1>PRESTASI SISWA</h1>
    <h1>TKR</h1>

    <p>
        BANGGA DENGAN KARYA DAN PENCAPAIAN<br>
        SISWA TEKNIK KENDARAAN RINGAN
    </p>
</div>


<div class="prestasi-section" id="prestasi-section">

<?php
$no = 1;
while($row = mysqli_fetch_assoc($query)) :
?>

    <div class="card <?= $no > 3 ? 'hidden-card' : '' ?>">
        <img src="gambar/<?= $row['foto']; ?>" alt="">

        <h2><?= strtoupper($row['deskripsi']); ?></h2>

        <p class="tanggal"><?= $row['tahun']; ?></p>

        <p class="nama"><?= strtoupper($row['nama_siswa']); ?></p>
    </div>

<?php
$no++;
endwhile;
?>

</div>


<div style="
    background-color: #0b6b75; 
    padding: 60px 60px; 
    text-align: left; 
    position: relative;
">

    <h1 style="
        color: white;
        font-size: 40px;
        font-weight: 900;
        line-height: 55px;
        margin-bottom: 40px;
        max-width: 800px;">
        KAMI PERCAYA BAHWA KETERAMPILAN DI BANGUN<br>
        LEWAT KERJA KERAS DAN SEMANGAT BELAJAR<br>
        TANPA HENTI
    </h1>

    <a id="btn-prestasi"
       style="
       display: inline-block;
       background-color: #d8e449;
       padding: 25px 60px;
       font-size: 35px;
       font-weight: 900;
       color: #0b6b75;
       border-radius: 80px;
       text-decoration: none;
       cursor:pointer;
       box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
       LIHAT SEMUA PRESTASI
    </a>

    <img src="gambar/logotkr.png"
         style="
         width: 300px;
         position: absolute;
         right: 40px;
         top: 50%;
         transform: translateY(-50%);
         ">
</div>


<script>
    const links = document.querySelectorAll(".nav-link");
    const indicator = document.querySelector(".nav-indicator");

    function updateIndicator(activeLink) {
        const rect = activeLink.getBoundingClientRect();
        const navRect = activeLink.parentElement.getBoundingClientRect();
        indicator.style.width = rect.width + "px";
        indicator.style.left = (rect.left - navRect.left) + "px";
    }
    const current = document.querySelector(".nav-link.active");
    if (current) updateIndicator(current);
    links.forEach(link => {
        link.addEventListener("click", () => updateIndicator(link));
    });
</script>


<script>
    const btnPrestasi = document.getElementById("btn-prestasi");
    const hiddenCards = document.querySelectorAll(".hidden-card");

    let expanded = false;

    btnPrestasi.addEventListener("click", () => {
        expanded = !expanded;

        hiddenCards.forEach(card => {
            card.style.display = expanded ? "block" : "none";
        });

        btnPrestasi.textContent = expanded
            ? "KEMBALI"
            : "LIHAT SEMUA PRESTASI";
    });
</script>

</body>
</html>