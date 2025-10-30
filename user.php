<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'anggota') {
    header('Location: login.php'); 
    exit;
}

$uid = $_SESSION['user']['anggota_id'];
$angg = mysqli_fetch_assoc(mysqli_query($conn,"SELECT a.*, j.nama_jabatan FROM anggota a LEFT JOIN jabatan j ON a.jabatan_id=j.id WHERE a.id=".intval($uid)." LIMIT 1"));

// Ambil data untuk dashboard
$kegiatan_terbaru = mysqli_query($conn,"SELECT * FROM kegiatan ORDER BY tanggal_mulai DESC LIMIT 3");
$total_kegiatan = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM kegiatan"))['total'];
$total_anggota = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM anggota"))['total'];
$iuran_saya = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(jumlah) as total FROM keuangan WHERE anggota_id=".intval($uid)." AND tipe='iuran'"))['total'];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard - Karang Taruna</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="header">
    <h1>Karang Taruna Desa</h1>
    <nav class="nav">
      <a href="user.php" class="active">Dashboard</a>
      <a href="profil.php">Profil Saya</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
  </header>

  <div class="container">
    <section class="hero">
      <h2>Selamat Datang, <?=htmlspecialchars($angg['nama'])?>!</h2>
      <p>Anda login sebagai <strong><?=htmlspecialchars($angg['nama_jabatan'])?></strong> Karang Taruna Desa</p>
    </section>

    <div class="stats">
      <div class="stat-card">
        <div class="stat-number"><?=$total_kegiatan?></div>
        <div class="stat-label">Total Kegiatan</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?=$total_anggota?></div>
        <div class="stat-label">Total Anggota</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">Rp <?=number_format($iuran_saya ?: 0,0,',','.')?></div>
        <div class="stat-label">Total Iuran Saya</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">Aktif</div>
        <div class="stat-label">Status Keanggotaan</div>
      </div>
    </div>

    <section class="section">
      <h2>Kegiatan Terbaru</h2>
      <div class="card-grid">
        <?php while($kegiatan = mysqli_fetch_assoc($kegiatan_terbaru)): ?>
          <div class="card">
            <h4><?=htmlspecialchars($kegiatan['nama_kegiatan'])?></h4>
            <div class="note">
              <?=date('d M Y', strtotime($kegiatan['tanggal_mulai']))?>
              <?php if($kegiatan['tanggal_selesai'] && $kegiatan['tanggal_selesai'] != $kegiatan['tanggal_mulai']): ?>
                - <?=date('d M Y', strtotime($kegiatan['tanggal_selesai']))?>
              <?php endif; ?>
            </div>
            <p style="margin-top: 8px; color: #555;"><?=nl2br(htmlspecialchars(substr($kegiatan['deskripsi'],0,120)))?>...</p>
          </div>
        <?php endwhile; ?>
      </div>
    </section>

    <section class="section">
      <h2>Quick Actions</h2>
      <div class="quick-actions">
        <a href="profil.php" class="action-btn">Edit Profil</a>
        <a href="profil.php#kegiatan" class="action-btn">Lihat Kegiatan</a>
        <a href="profil.php#iuran" class="action-btn">Riwayat Iuran</a>
        <a href="logout.php" class="action-btn">Logout</a>
      </div>
    </section>

    <footer class="footer">
      <p>Kontak: karangtaruna@desa.id | © <?=date('Y')?> Karang Taruna Desa</p>
    </footer>
  </div>
</body>
</html>