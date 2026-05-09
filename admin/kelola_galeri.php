<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
include '../pengaturan/koneksi.php';

// Upload Foto Galeri
if(isset($_POST['upload'])){
    $deskripsi = $_POST['deskripsi'];
    $nama_file = $_FILES['foto']['name'];
    $tmp_file = $_FILES['foto']['tmp_name'];

    // Pindah file ke folder gambar/
    move_uploaded_file($tmp_file, '../gambar/'.$nama_file);

    // Simpan ke database
    mysqli_query($koneksi, "INSERT INTO galeri (foto, deskripsi) VALUES ('$nama_file','$deskripsi')");
    header("Location: kelolagaleri.php");
}

// Hapus foto
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $data = mysqli_query($koneksi, "SELECT * FROM galeri WHERE id_galeri='$id'");
    $foto = mysqli_fetch_assoc($data);
    unlink('../gambar/'.$foto['foto']); // hapus file fisik
    mysqli_query($koneksi, "DELETE FROM galeri WHERE id_galeri='$id'");
    header("Location: kelolagaleri.php");
}

// Ambil semua galeri
$data = mysqli_query($koneksi, "SELECT * FROM galeri");
?>

<h1>Kelola Galeri</h1>

<!-- Form Upload Foto -->
<h3>Upload Foto Baru</h3>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="foto" required><br><br>
    <textarea name="deskripsi" placeholder="Deskripsi (opsional)"></textarea><br><br>
    <button type="submit" name="upload">Upload</button>
</form>

<hr>

<!-- Tabel Galeri -->
<h3>Daftar Foto</h3>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Foto</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($data)): ?>
    <tr>
        <td><?php echo $row['id_galeri']; ?></td>
        <td><img src="../gambar/<?php echo $row['foto']; ?>" width="100"></td>
        <td><?php echo $row['deskripsi']; ?></td>
        <td>
            <a href="kelolagaleri.php?hapus=<?php echo $row['id_galeri']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
