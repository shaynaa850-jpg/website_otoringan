
<?php
include 'pengaturan/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM fasilitas");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Fasilitas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #0d6c7a;
      color: white;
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

    .nav-link {
      position: relative;
      padding: 8px 14px;
      text-decoration: none;
      color: black;
      font-weight: bold;
      z-index: 2;
    }

    .nav-indicator {
      position: absolute;
      bottom: 4px;
      height: 28px;
      background: yellow;
      border-radius: 6px;
      z-index: 1;
      transition: 0.3s ease;
    }

    .user-icon img {
      width: 50px;
      cursor: pointer;
      border-radius: 50%;
    }

    
    .login-popup {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
      z-index: 99999;
    }

    .login-box {
      background: white;
      padding: 30px;
      border-radius: 12px;
      width: 300px;
      text-align: center;
    }

    .login-box input {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    .login-box button {
      width: 100%;
      padding: 10px;
      background: #0d6c7a;
      color: white;
      border: none;
      cursor: pointer;
      border-radius: 8px;
      font-weight: bold;
    }

    .close-login {
      margin-top: 10px;
      color: #0d6c7a;
      cursor: pointer;
      font-weight: bold;
    }

    
    .title-box {
      text-align: center;
      padding: 25px 10px;
    }

    .title-box h1 {
      margin-bottom: 5px;
      font-size: 28px;
      color: yellow;
    }

    
    .main-gallery {
      max-width: 900px;
      margin: 30px auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px;
      padding: 20px;
    }

    .main-gallery img,
    .extra-gallery img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border: 5px solid yellow;
      border-radius: 10px;
    }

    
    .extra-gallery {
      display: none;
      max-width: 900px;
      margin: 0 auto;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px;
      padding: 20px;
    }

    
    .btn {
      display: block;
      width: 250px;
      background: yellow;
      color: black;
      padding: 12px;
      text-align: center;
      font-weight: bold;
      border-radius: 30px;
      margin: 30px auto;
      text-decoration: none;
      cursor: pointer;
    }
  </style>
</head>

<body>


<div class="login-popup" id="loginPopup">
  <div class="login-box">
    <h2>User Login</h2>
    <input type="email" id="email" placeholder="Email">
    <input type="password" id="password" placeholder="Password">
    <button onclick="loginUser()">Login</button>
    <p class="close-login" onclick="closeLogin()">Tutup</p>
  </div>
</div>


<header>
  <div class="logo">
    <img src="gambar/logo.png" alt="Logo">
    OtoRingan
  </div>

  <nav class="main-nav">
    <a href="index.php" class="nav-link">Home</a>
    <a href="tentang_kami.php" class="nav-link">Tentang Kami</a>
    <a href="fasilitas_lainnya.php" class="nav-link active">Fasilitas</a>
    <a href="prestasi.php" class="nav-link">Prestasi</a>
    <a href="hubungi_kami.html" class="nav-link">Hubungi Kami</a>

    <span class="nav-indicator"></span>
  </nav>

  <div class="user-icon" onclick="openLogin()">
    <img src="gambar/user-icon.png" alt="User">
  </div>
</header>


<div class="title-box">
  <h1>Fasilitas</h1>
  <p>Fasilitas utama yang tersedia di bengkel</p>
</div>


<?php
$no = 0;
?>

<div class="main-gallery">

<?php while($data = mysqli_fetch_assoc($query)) : ?>

  <?php if($no < 2) : ?>

    <img src="gambar/<?= $data['foto']; ?>">

  <?php endif; ?>

<?php $no++; endwhile; ?>

</div>


<div id="lihatBtn" class="btn">LIHAT SELENGKAPNYA</div>


<div class="extra-gallery" id="extraGallery">

<?php
$query2 = mysqli_query($koneksi, "SELECT * FROM fasilitas");
$no = 0;

while($data = mysqli_fetch_assoc($query2)) :
?>

  <?php if($no >= 2) : ?>

    <img src="gambar/<?= $data['foto']; ?>">

  <?php endif; ?>

<?php $no++; endwhile; ?>

</div>


<div id="kembaliBtn" class="btn" style="display:none;">KEMBALI</div>


<script>

document.addEventListener("DOMContentLoaded", function () {
  const links = document.querySelectorAll(".nav-link");
  const indicator = document.querySelector(".nav-indicator");

  function moveIndicator(el) {
    indicator.style.left = el.offsetLeft + "px";
    indicator.style.width = el.offsetWidth + "px";
  }

  function setActiveByUrl() {
    const current = window.location.pathname.split("/").pop();

    links.forEach(link => {
      const href = link.getAttribute("href");

      if (current === href || (current === "" && href === "index.html")) {
        links.forEach(l => l.classList.remove("active"));
        link.classList.add("active");
        moveIndicator(link);
      }
    });
  }

  links.forEach(link => {
    link.addEventListener("click", function () {
      links.forEach(l => l.classList.remove("active"));
      this.classList.add("active");
      moveIndicator(this);
    });
  });

  setActiveByUrl();

  window.addEventListener("resize", () => {
    const active = document.querySelector(".nav-link.active");
    if (active) moveIndicator(active);
  });
});


function openLogin() {
  document.getElementById("loginPopup").style.display = "flex";
}

function closeLogin() {
  document.getElementById("loginPopup").style.display = "none";
}

function loginUser() {
  const email = document.getElementById("email").value;
  const pass = document.getElementById("password").value;

  if(email.trim() !== "" && pass.trim() !== "") {
    alert("Login berhasil!");
  } else {
    alert("Email dan Password harus diisi!");
  }
}


const lihatBtn = document.getElementById("lihatBtn");
const kembaliBtn = document.getElementById("kembaliBtn");
const extraGallery = document.getElementById("extraGallery");

lihatBtn.onclick = () => {
  extraGallery.style.display = "grid";
  kembaliBtn.style.display = "block";
  lihatBtn.style.display = "none";
};

kembaliBtn.onclick = () => {
  extraGallery.style.display = "none";
  kembaliBtn.style.display = "none";
  lihatBtn.style.display = "block";
};
</script>

</body>
</html>
