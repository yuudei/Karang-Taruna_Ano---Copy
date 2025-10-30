<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'anggota') {
    header('Location: login.php'); 
    exit;
}

$uid = $_SESSION['user']['anggota_id'];
if (!$uid) { 
    echo "Data anggota tidak ditemukan."; 
    exit; 
}

// update profil
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profil'])) {
    $nama = $_POST['nama']; 
    $nik = $_POST['nik']; 
    $tempat = $_POST['tempat']; 
    $tanggal = $_POST['tanggal']; 
    $jk = $_POST['jk']; 
    $no_hp = $_POST['no_hp']; 
    $alamat = $_POST['alamat'];
    
    $stmt = mysqli_prepare($conn,"UPDATE anggota SET nama=?,nik=?,tempat_lahir=?,tanggal_lahir=?,jenis_kelamin=?,no_hp=?,alamat=? WHERE id=?");
    mysqli_stmt_bind_param($stmt,"sssssssi",$nama,$nik,$tempat,$tanggal,$jk,$no_hp,$alamat,$uid);
    mysqli_stmt_execute($stmt);
    $msg = 'Profil berhasil disimpan.';
}

$angg = mysqli_fetch_assoc(mysqli_query($conn,"SELECT a.*, j.nama_jabatan FROM anggota a LEFT JOIN jabatan j ON a.jabatan_id=j.id WHERE a.id=".intval($uid)." LIMIT 1"));
$keg = mysqli_query($conn,"SELECT * FROM kegiatan ORDER BY tanggal_mulai DESC");
$kas = mysqli_query($conn,"SELECT * FROM keuangan WHERE anggota_id=".intval($uid)." ORDER BY tanggal DESC");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Profil Saya - Karang Taruna</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="header">
    <h1>Karang Taruna Desa</h1>
    <nav class="nav">
      <a href="user.php">Dashboard</a>
      <a href="profil.php" class="active">Profil Saya</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </nav>
  </header>

  <div class="container">
    <?php if($msg): ?>
      <div class="success"><?=htmlspecialchars($msg)?></div>
    <?php endif; ?>

    <section class="section">
      <h2>Detail Profil</h2>
      <form method="post">
        <div class="form-row">
          <input class="input" name="nama" value="<?=htmlspecialchars($angg['nama'])?>" placeholder="Nama Lengkap" required>
        </div>
        <div class="form-row">
          <input class="input" name="nik" value="<?=htmlspecialchars($angg['nik'])?>" placeholder="NIK">
        </div>
        <div class="form-row">
          <input class="input" name="tempat" value="<?=htmlspecialchars($angg['tempat_lahir'])?>" placeholder="Tempat Lahir">
        </div>
        <div class="form-row">
          <input class="input" type="date" name="tanggal" value="<?=htmlspecialchars($angg['tanggal_lahir'])?>">
        </div>
        <div class="form-row">
          <select class="input" name="jk">
            <option value="L" <?=($angg['jenis_kelamin']=='L')?'selected':''?>>Laki-laki</option>
            <option value="P" <?=($angg['jenis_kelamin']=='P')?'selected':''?>>Perempuan</option>
          </select>
        </div>
        <div class="form-row">
          <input class="input" name="no_hp" value="<?=htmlspecialchars($angg['no_hp'])?>" placeholder="Nomor HP">
        </div>
        <div class="form-row">
          <textarea class="input" name="alamat" placeholder="Alamat" rows="3"><?=htmlspecialchars($angg['alamat'])?></textarea>
        </div>
        <div class="form-row">
          <button class="button" name="update_profil">Simpan Profil</button>
        </div>
      </form>
      <p style="margin-top: 1rem; padding: 12px; background: var(--accent); border-radius: var(--radius);">
        <strong>Jabatan:</strong> <?=htmlspecialchars($angg['nama_jabatan'])?>
      </p>
    </section>

    <section class="section" id="kegiatan">
      <h2>Daftar Kegiatan</h2>
      <div class="card-grid">
        <?php while($r=mysqli_fetch_assoc($keg)): ?>
          <div class="card">
            <h4><?=htmlspecialchars($r['nama_kegiatan'])?></h4>
            <div class="note">
              <?=htmlspecialchars($r['tanggal_mulai'])?>
              <?php if($r['tanggal_selesai'] && $r['tanggal_selesai'] != $r['tanggal_mulai']): ?>
                - <?=$r['tanggal_selesai']?>
              <?php endif; ?>
            </div>
            <p style="margin-top: 8px; color: #555;"><?=nl2br(htmlspecialchars(substr($r['deskripsi'],0,140)))?></p>
          </div>
        <?php endwhile; ?>
      </div>
    </section>

    <section class="section" id="iuran">
      <h2>Riwayat Kas / Iuran</h2>
      <table class="table">
        <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Jenis</th>
          <th>Keterangan</th>
          <th>Jumlah</th>
        </tr>
        <?php $i=1; while($r=mysqli_fetch_assoc($kas)): ?>
          <tr>
            <td><?=$i?></td>
            <td><?=htmlspecialchars($r['tanggal'])?></td>
            <td><?=htmlspecialchars($r['tipe'])?></td>
            <td><?=htmlspecialchars($r['keterangan'])?></td>
            <td>Rp <?=number_format($r['jumlah'],0,',','.')?></td>
          </tr>
        <?php $i++; endwhile; ?>
        <?php if($i == 1): ?>
          <tr>
            <td colspan="5" style="text-align: center; color: #666;">Belum ada riwayat iuran</td>
          </tr>
        <?php endif; ?>
      </table>
    </section>

    <footer class="footer">
      © <?=date('Y')?> Karang Taruna Desa
    </footer>
  </div>
</body>
</html>