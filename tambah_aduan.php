<?php
require 'config/koneksi.php';
cekLogin();

if ($_SESSION['role'] != 'pelapor') {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id  = $_SESSION['user_id'];
    $judul    = mysqli_real_escape_string($conn, $_POST['judul']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $isi      = mysqli_real_escape_string($conn, $_POST['isi_laporan']);
    
    $nama_file = "";
    if (!empty($_FILES['lampiran']['name'])) {
        $ext = pathinfo($_FILES['lampiran']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        if (in_array(strtolower($ext), $allowed)) {
            $nama_file = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "", $_FILES['lampiran']['name']);
            move_uploaded_file($_FILES['lampiran']['tmp_name'], "uploads/" . $nama_file);
        }
    }

    $query = "INSERT INTO complaints (user_id, judul, kategori, isi_laporan, lampiran) 
              VALUES ('$user_id', '$judul', '$kategori', '$isi', '$nama_file')";
    mysqli_query($conn, $query);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buat Pengaduan Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="topbar">
    <h2>Layanan Pengaduan Kampus</h2>
    <div>
        <a href="dashboard.php">Kembali ke Dashboard</a>
    </div>
</div>

<div class="container">
    <h3>Form Kirim Pengaduan</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Judul Pengaduan</label>
            <input type="text" name="judul" class="form-control" placeholder="Contoh: AC Ruang Kelas 402 Tidak Dingin" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
                <option value="Fasilitas & Sarpras">Fasilitas & Sarpras</option>
                <option value="Administrasi & Akademik">Administrasi & Akademik</option>
                <option value="Kebersihan & Keamanan">Kebersihan & Keamanan</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>
        <div class="form-group">
            <label>Detail Kejadian / Keluhan</label>
            <textarea name="isi_laporan" rows="5" class="form-control" required></textarea>
        </div>
        <div class="form-group">
            <label>Lampiran Bukti (Opsional - JPG/PNG/PDF)</label>
            <input type="file" name="lampiran" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
        </div>
        <button type="submit" class="btn btn-green">Kirim Aduan</button>
        <a href="dashboard.php" class="btn btn-gray">Batal</a>
    </form>
</div>

</body>
</html>