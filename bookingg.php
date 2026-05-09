<?php
include('pengaturan/koneksi.php');

// ambil tanggal hari ini
$today = date('Y-m-d');

// hitung jumlah booking hari ini
$cek = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM booking_user WHERE tanggal = '$today'");
$data = mysqli_fetch_assoc($cek);
$total = $data['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Booking Service</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 12px rgba(0,0,0,0.15);
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #2a90ff;
            color: white;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
        }

        button:hover {
            background: #1d73d4;
        }

        .alert {
            text-align: center;
            color: red;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .btn-kembali{
        display: block;
        text-align: center;
        margin-top: 12px;
        padding: 12px;
        background: gray;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-size: 16px;
        }

    .btn-kembali:hover{
    background: #555;
    }

    </style>
</head>

<body>

<div class="container">
    <h2 style="text-align:center;">Form Booking Service</h2>

    <!-- NOTIF KALAU PENUH -->
    <?php if ($total >= 3): ?>
        <div class="alert">
            ❌ Kuota booking hari ini sudah penuh!
        </div>
    <?php endif; ?>

    <form action="submit_booking.php" method="POST">

        <label>Nama:</label>
        <input type="text" name="nama" required>

        <label>Nomor HP:</label>
        <input type="text" name="nomor" required>

        <label>Tanggal Booking:</label>
        <input type="date" name="tanggal" required>

        <label>Pilih Jenis Kerusakan / Service:</label>
        <select name="service" required>
            <option value="" disabled selected>— Pilih Service —</option>
            <option value="Ganti Oli">Ganti Oli</option>
            <option value="Tune Up">Tune Up</option>
            <option value="Mesin Bermasalah">Mesin Bermasalah</option>
            <option value="Rem Bermasalah">Rem Bermasalah</option>
            <option value="AC Tidak Dingin">AC Tidak Dingin</option>
            <option value="Kelistrikan">Kelistrikan</option>
            <option value="Kaki-kaki / Suspensi">Kaki-kaki / Suspensi</option>
            <option value="Lainnya">Lainnya</option>
        </select>

        <label>Detail Tambahan (Opsional):</label>
        <textarea name="detail" rows="4" placeholder="Contoh: mesin berbunyi keras, oli bocor, dll"></textarea>

        <!-- BUTTON AKTIF / NONAKTIF -->
        <?php if ($total < 3): ?>
            <button type="submit">Kirim Booking</button>
        <?php else: ?>
            <button type="button" disabled style="background: gray;">
                Kuota Penuh
            </button>
        <?php endif; ?>

        <a href="hubungi_kami.html" class="btn-kembali">
        Kembali
        </a>

    </form>
</div>

</body>
</html>