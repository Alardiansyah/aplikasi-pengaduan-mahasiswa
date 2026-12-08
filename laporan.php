<?php
require 'config/koneksi.php';
cekLogin();

if ($_SESSION['role'] == 'pelapor') {
    header("Location: dashboard.php");
    exit;
}

$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$where = "";
if ($filter_status != '') {
    $safe_status = mysqli_real_escape_string($conn, $filter_status);
    $where = "WHERE complaints.status = '$safe_status'";
}

$sql = "SELECT complaints.*, users.nama, users.username FROM complaints 
        JOIN users ON complaints.user_id = users.id 
        $where ORDER BY complaints.tanggal_lapor DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rekap Laporan Pengaduan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="topbar">
    <h2>Layanan Pengaduan Kampus</h2>
    <div>
        <a href="dashboard.php">Data Aduan</a>
        <a href="laporan.php">Rekap Laporan</a>
        <a href="logout.php">Keluar</a>
    </div>
</div>

<div class="container">
    <h3>Laporan Rekapitulasi Pengaduan Mahasiswa</h3>

    <form method="GET" class="no-print" style="margin-bottom:15px; display:flex; gap:10px; align-items:center;">
        <label>Filter Status:</label>
        <select name="status" class="form-control" style="width:180px;">
            <option value="">-- Semua Status --</option>
            <option value="Pending" <?= $filter_status == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Proses" <?= $filter_status == 'Proses' ? 'selected' : '' ?>>Proses</option>
            <option value="Selesai" <?= $filter_status == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
        </select>
        <button type="submit" class="btn">Tampilkan</button>
        <button type="button" onclick="window.print()" class="btn btn-green">Cetak / Simpan PDF</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>NIM</th>
                <th>Nama Pelapor</th>
                <th>Kategori</th>
                <th>Judul Pengaduan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($row['tanggal_lapor'])) ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['kategori']) ?></td>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= $row['status'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>