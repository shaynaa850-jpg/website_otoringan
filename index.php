<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>OtoRingan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: #f2f2f2;
    }

    header {
      align-items: flex-start;   
      padding-top: 25px;
      background: #4ea3b6;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 20px;
      font-weight: bold;
    }

    .logo img {
      width: 40px;
    }

  
    .main-nav {
      position: relative;
      display: flex;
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

    .main-nav .nav-link.active {
      color: black;
    }

    .main-nav .nav-indicator {
      position: absolute;
      bottom: 0;
      height: 38px;
      background: yellow;
      border-radius: 6px;
      z-index: 1;
      transition: all 0.3s ease;
    }

    .hero {
      height: 450px;
      background: url('gambar/Bg-hero.jpg') no-repeat center;
      background-size: cover;
      position: relative;
      color: white;
      padding: 50px;
    }

    .hero::before {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.45);
    }

    .hero-content {
      position: relative;
      max-width: 1000px;
      z-index: 2;
    }

    .hero h4 {
      color: yellow;
      margin-bottom: 15px;
      font-size: 26px;
      letter-spacing: 1px;
    }

    .hero h1 {
      font-size: 70px;
      line-height: 1;
      font-weight: 900;
      white-space: normal;
    }

    .btn {
      background: yellow;
      color: black;
      padding: 12px 20px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: bold;
      display: inline-block;
    }

    .services {
      background: #0d6c7a;
      color: white;
      padding: 50px 20px;
      text-align: center;
    }

    .services h2 {
      color: yellow;
      margin-bottom: 10px;
    }

    .service-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 40px 60px;
      max-width: 1000px;
      margin: 40px auto;
    }

    .service-item img {
      width: 60px;
      margin-bottom: 15px;
      filter: invert(1);
    }

    .service-item h3 {
      margin-bottom: 10px;
      min-height: 24px;
    }

    .service-item p {
      min-height: 40px;
    }

    .cta {
      background: #e5e5e5;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 30px;
      flex-wrap: wrap;
      position: relative;
      overflow: hidden;
    }

    .cta-left {
      display: flex;
      align-items: center;
      flex-direction: row;
      gap: 15px;
    }

    .gear-icon {
      width: 45px;
      height: 45px;
      object-fit: contain;
    }

    .cta-box {
      background: #cddc39;
      color: #000;
      padding: 12px 40px;
      font-weight: bold;
      border-radius: 4px;
      white-space: nowrap;
      text-transform: lowercase;
    }

    .user-icon img {
      width: 65px;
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
      position: relative;
      z-index: 100000;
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
    <a href="tentang_kami.php" class="nav-link">Tentang Kami</a>
    <a href="fasilitas_lainnya.php" class="nav-link">Fasilitas</a>
    <a href="prestasi.php" class="nav-link">Prestasi</a>
    <a href="hubungi_kami.html" class="nav-link">Hubungi Kami</a>

    <span class="nav-indicator"></span>
  </nav>

 <div class="user-icon" onclick="openLogin()">
  <img id="fotoUser" src="gambar/user-icon.png" alt="User">
</div>
</header>

<section class="hero">
  <div class="hero-content">
    <h4>WE TAKE YOUR CAR OF IT</h4>
    <h1>IT'S TIME TO COME TO REPAIR YOUR CAR</h1>
    
   
    
  </div>
</section>

<section class="cta">
  <div class="cta-left">
    <img src="gambar/gear.png" class="gear-icon" alt="Gear">
    <h3>Apakah kamu siap? <span>Let's repair it now!</span></h3>
  </div>

  <div class="cta-box">book an appointment</div>
</section>

<section class="services">
  <h2>we offer services</h2>
  <p>our car services</p>

  <div class="service-grid">
    <div class="service-item">
      <img src="gambar/icon-oil.png" alt="">
      <h3>Ganti Oli & Filter</h3>
      <p>Menggunakan Oli Asli TMO</p>
      <p>Paket Ganti Oli TMO 10W-40: Rp 350k</p>
    </div>

    <div class="service-item">
      <img src="gambar/icon-tire.png" alt="">
      <h3>Pemeriksaan Menyeluruh</h3>
      <p>Deteksi dini masalah mobil</p>
    </div>

    <div class="service-item">
      <img src="gambar/icon-battery.png" alt="">
      <h3>Servis Rem</h3>
      <p>Keamanan prioritas utama</p>
    </div>

    <div class="service-item">
      <img src="gambar/icon-oil.png" alt="">
      <h3>Ganti Oli & Filter</h3>
      <p>Menggunakan Oli Asli TMO</p>
      <p>Paket Ganti Oli TMO 5W-30: Rp 800k</p>
    </div>
  </div>
</section>


<script>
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

    localStorage.setItem("userData", "true");

    alert("Login berhasil!");
    window.location.href = "index.php";

  } else {
    alert("Email dan Password harus diisi!");
  }
}
</script>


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
</script>

</body>
</html>
