<?php
require 'config/koneksi.php';
cekLogin();

$id = intval($_GET['id']);
$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Proses kirim tanggapan & ubah status
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['tanggapan']) && !empty(trim($_POST['tanggapan']))) {
        $tanggapan = mysqli_real_escape_string($conn, $_POST['tanggapan']);
        mysqli_query($conn, "INSERT INTO responses (complaint_id, user_id, tanggapan) VALUES ('$id', '$user_id', '$tanggapan')");
    }
    if ($role != 'pelapor' && isset($_POST['status'])) {
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        mysqli_query($conn, "UPDATE complaints SET status = '$status' WHERE id = '$id'");
    }
    header("Location: detail_aduan.php?id=$id");
    exit;
}

$q_aduan = mysqli_query($conn, "SELECT complaints.*, users.nama, users.username FROM complaints 
                                JOIN users ON complaints.user_id = users.id 
                                WHERE complaints.id = '$id'");
$aduan = mysqli_fetch_assoc($q_aduan);

if (!$aduan) {
    die("Data tidak ditemukan.");
}

$q_tanggapan = mysqli_query($conn, "SELECT responses.*, users.nama, users.role FROM responses 
                                    JOIN users ON responses.user_id = users.id 
                                    WHERE responses.complaint_id = '$id' 
                                    ORDER BY responses.id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Tiket #<?= $aduan['id'] ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="topbar">
    <h2>Layanan Pengaduan Kampus</h2>
    <div>
        <a href="dashboard.php">Kembali ke Daftar</a>
    </div>
</div>

<div class="container">
    <h3>Detail Tiket Pengaduan #<?= $aduan['id'] ?></h3>
    
    <table>
        <tr>
            <th width="22%">Nama Pelapor</th>
            <td><?= htmlspecialchars($aduan['nama']) ?> (<?= htmlspecialchars($aduan['username']) ?>)</td>
        </tr>
        <tr>
            <th>Tanggal Lapor</th>
            <td><?= date('d-m-Y H:i', strtotime($aduan['tanggal_lapor'])) ?></td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td><?= htmlspecialchars($aduan['kategori']) ?></td>
        </tr>
        <tr>
            <th>Judul</th>
            <td><strong><?= htmlspecialchars($aduan['judul']) ?></strong></td>
        </tr>
        <tr>
            <th>Status Saat Ini</th>
            <td><span class="badge status-<?= $aduan['status'] ?>"><?= $aduan['status'] ?></span></td>
        </tr>
        <tr>
            <th>Isi Laporan</th>
            <td><?= nl2br(htmlspecialchars($aduan['isi_laporan'])) ?></td>
        </tr>
        <tr>
            <th>Lampiran</th>
            <td>
                <?php if ($aduan['lampiran']): ?>
                    <a href="uploads/<?= htmlspecialchars($aduan['lampiran']) ?>" target="_blank">Lihat File Lampiran</a>
                <?php else: ?>
                    <em>Tidak ada lampiran</em>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <h3 style="margin-top:25px;">Riwayat Tanggapan</h3>
    <?php if (mysqli_num_rows($q_tanggapan) == 0): ?>
        <p style="color:#666;">Belum ada tanggapan dari petugas.</p>
    <?php else: ?>
        <?php while ($t = mysqli_fetch_assoc($q_tanggapan)): ?>
            <div class="box-tanggapan">
                <div style="font-size:12px; color:#555; margin-bottom:5px;">
                    <strong><?= htmlspecialchars($t['nama']) ?></strong> (<?= strtoupper($t['role']) ?>) - <?= date('d/m/Y H:i', strtotime($t['tanggal_tanggapan'])) ?>
                </div>
                <div><?= nl2br(htmlspecialchars($t['tanggapan'])) ?></div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>

    <form method="POST" style="margin-top:20px; border-top:1px solid #ddd; padding-top:15px;">
        <?php if ($role != 'pelapor'): ?>
            <div class="form-group">
                <label>Ubah Status Tiket</label>
                <select name="status" class="form-control" style="max-width:250px;">
                    <option value="Pending" <?= $aduan['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Proses" <?= $aduan['status'] == 'Proses' ? 'selected' : '' ?>>Proses</option>
                    <option value="Selesai" <?= $aduan['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
        <?php endif; ?>

        <div class="form-group">
            <label>Tulis Tanggapan / Balasan</label>
            <textarea name="tanggapan" rows="3" class="form-control" placeholder="Tulis pesan tindak lanjut di sini..."></textarea>
        </div>
        <button type="submit" class="btn">Simpan Tanggapan</button>
    </form>
</div>

</body>
</html>