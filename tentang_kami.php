<?php
include 'pengaturan/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM tentang_kami LIMIT 1");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang Kami</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #006b75;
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

    .container {
      max-width: 1100px;
      margin: auto;
      padding: 25px;
      color: white;
    }

    h2 {
      font-size: 32px;
      font-weight: bold;
    }

    .row {
      display: flex;
      gap: 20px;
      margin-top: 25px;
      flex-wrap: wrap;
    }

    .col {
      flex: 1;
      min-width: 320px;
    }

    .section-box {
      background: #d9e021;
      padding: 25px;
      border-radius: 10px;
      border: 8px solid #116c7c;
    }

    .section-title {
      background: #116c7c;
      color: white;
      padding: 10px 20px;
      font-size: 28px;
      font-weight: bold;
      display: inline-block;
      border-radius: 10px;
      margin-bottom: 15px;
    }

    .text {
      color: #333;
      font-size: 20px;
      text-align: center;
      line-height: 1.7;
      font-weight: 500;
    }

    .img-box {
      background: #d9e021;
      padding: 18px;
      border-radius: 10px;
      border: 8px solid #116c7c;
    }

    .img-box img {
      width: 100%;
      border-radius: 10px;
    }

  </style>
</head>

<body>

<div class="login-popup" id="loginPopup">
  <div class="login-box">
    <h2>User Login</h2>

    <input type="email" id="email" placeholder="Email" required>
    <input type="password" id="password" placeholder="Password" required>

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
    <a href="tentang_kami.php" class="nav-link active">Tentang Kami</a>
    <a href="fasilitas_lainnya.php" class="nav-link">Fasilitas</a>
    <a href="prestasi.php" class="nav-link">Prestasi</a>
    <a href="hubungi_kami.html" class="nav-link">Hubungi Kami</a>

    <span class="nav-indicator"></span>
  </nav>

  <div class="user-icon" onclick="openLogin()">
    <img src="gambar/user-icon.png" alt="User">
  </div>
</header>

<div class="container">

  <h2>TENTANG BENGKEL 🔧</h2>

  <div class="row">
    <div class="col">
      <div class="section-box">
        <div class="section-title">KEUNGGULAN</div>

        <div class="text">
          <?= nl2br(htmlspecialchars($data['keunggulan'] ?? '')) ?>
        </div>

      </div>
    </div>

    <div class="col">
      <div class="img-box">

        <?php if(!empty($data['foto'])): ?>
          <img src="gambar/<?= $data['foto']; ?>" alt="Bengkel">
        <?php endif; ?>

      </div>
    </div>
  </div>

  <div class="section-box" style="margin-top:25px;">
    <div class="section-title">SEJARAH KAMI</div>

    <div class="text">
      <?= nl2br(htmlspecialchars($data['sejarah'] ?? '')) ?>
    </div>

  </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

  const links = document.querySelectorAll(".main-nav .nav-link");
  const indicator = document.querySelector(".nav-indicator");

  function moveIndicator(el) {
    indicator.style.left = el.offsetLeft + "px";
    indicator.style.width = el.offsetWidth + "px";
  }

  function setActiveByUrl() {
    const current = window.location.pathname.split("/").pop();

    links.forEach(link => {
      const href = link.getAttribute("href");

      if (current === href || (current === "" && href === "index.php")) {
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
</script>

</body>
</html>