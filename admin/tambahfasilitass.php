<?php
session_start();
include '../pengaturan/koneksi.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);

    // Validasi nama
    if ($nama === "") {
        $error = "Nama fasilitas harus diisi.";
    }

    // Validasi file
    if (empty($error)) {
        if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            $error = "Foto harus diupload.";
        } else {
            $file = $_FILES['foto'];

            
            $extValid = ['jpg','jpeg','png','gif'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

           
            $maxSize = 2 * 1024 * 1024;

            if (!in_array($ext, $extValid)) {
                $error = "Format foto harus JPG, JPEG, PNG, atau GIF.";
            }
            elseif ($file['size'] > $maxSize) {
                $error = "Ukuran foto maksimal 2MB.";
            }
            else {
                $mime = mime_content_type($file['tmp_name']);
                $allowedMime = ['image/jpeg','image/png','image/gif'];

                if (!in_array($mime, $allowedMime)) {
                    $error = "File bukan gambar valid.";
                } else {
                    $newName = uniqid("fas_", true) . "." . $ext;

                    if (move_uploaded_file($file['tmp_name'], "../gambar/" . $newName)) {

                        $stmt = mysqli_prepare($koneksi,
                            "INSERT INTO fasilitas (nama_fasilitas, foto) VALUES (?, ?)");
                        mysqli_stmt_bind_param($stmt, "ss", $nama, $newName);
                        mysqli_stmt_execute($stmt);

                        header("Location: tampilfasilitas_admin.php");
                        exit;
                    } else {
                        $error = "Gagal upload foto.";
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Fasilitas</title>

    <style>
        body {
            font-family: Arial;
            background: #e7f3ef; 
            margin: 0;
            padding: 0;
        }

        .container {
            width: 420px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #2c5e4e;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
            color: #2c5e4e;
        }

        input[type="text"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #4a8f7b;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        button:hover {
            background: #3b7a69;
        }

        .alert {
            background: #ffdddd;
            color: #d10000;
            padding: 10px;
            border-left: 5px solid red;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .back-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            margin-top: 15px;
            color: white;
            background: #6c757d;
            padding: 10px;
            border-radius: 6px;
        }

        .back-btn:hover {
            background: #5a6268;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Fasilitas</h2>

    <?php if ($error): ?>
        <div class="alert"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Nama Fasilitas:</label>
        <input type="text" name="nama" required>

        <label>Foto:</label>
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.gif" required>

        <button type="submit">Simpan</button>
    </form>

    <a href="tampilfasilitas_admin.php" class="back-btn">Kembali</a>

</div>

</body>
</html>
