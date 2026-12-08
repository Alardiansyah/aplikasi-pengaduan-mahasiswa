<?php
require 'config/koneksi.php';
cekLogin();

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];

// Jika pelapor, hanya tampilkan aduannya sendiri. Jika admin/petugas, tampilkan semua.
if ($role == 'pelapor') {
    $sql = "SELECT complaints.*, users.nama FROM complaints 
            JOIN users ON complaints.user_id = users.id 
            WHERE complaints.user_id = '$user_id' 
            ORDER BY complaints.id DESC";
} else {
    $sql = "SELECT complaints.*, users.nama FROM complaints 
            JOIN users ON complaints.user_id = users.id 
            ORDER BY complaints.id DESC";
}
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Sistem Pengaduan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="topbar">
    <h2>Layanan Pengaduan Kampus</h2>
    <div>
        <span>Halo, <?= htmlspecialchars($_SESSION['nama']) ?> (<?= strtoupper($role) ?>)</span>
        <a href="dashboard.php">Data Aduan</a>
        <?php if ($role != 'pelapor'): ?>
            <a href="laporan.php">Rekap Laporan</a>
        <?php endif; ?>
        <a href="logout.php">Keluar</a>
    </div>
</div>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h3>Daftar Tiket Pengaduan</h3>
        <?php if ($role == 'pelapor'): ?>
            <a href="tambah_aduan.php" class="btn btn-green">+ Buat Pengaduan Baru</a>
        <?php endif; ?>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="16%">Tanggal</th>
                <?php if ($role != 'pelapor'): ?>
                    <th>Pelapor</th>
                <?php endif; ?>
                <th>Kategori</th>
                <th>Judul Aduan</th>
                <th width="12%">Status</th>
                <th width="12%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data pengaduan.</td>
                </tr>
            <?php else: 
                while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['tanggal_lapor'])) ?></td>
                    <?php if ($role != 'pelapor'): ?>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                    <?php endif; ?>
                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><span class="badge status-<?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                    <td>
                        <a href="detail_aduan.php?id=<?= $row['id'] ?>" class="btn">Detail</a>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>