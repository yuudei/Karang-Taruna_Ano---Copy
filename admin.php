<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php'); exit;
}

$tab = $_GET['tab'] ?? 'dashboard';
$action = $_GET['action'] ?? '';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_anggota'])) {
        $id = intval($_POST['id'] ?? 0);
        $nik = $_POST['nik']; $nama = $_POST['nama']; $alamat = $_POST['alamat'];
        $tempat = $_POST['tempat']; $tanggal = $_POST['tanggal']; $jk = $_POST['jk']; $no_hp = $_POST['no_hp']; $jab = $_POST['jabatan']?:NULL;
        if ($id>0) {
            $stmt = mysqli_prepare($conn, "UPDATE anggota SET nik=?,nama=?,tempat_lahir=?,tanggal_lahir=?,jenis_kelamin=?,alamat=?,no_hp=?,jabatan_id=? WHERE id=?");
            mysqli_stmt_bind_param($stmt,"ssssssiii",$nik,$nama,$tempat,$tanggal,$jk,$alamat,$no_hp,$jab,$id);
            mysqli_stmt_execute($stmt);
            $msg = 'Anggota diperbarui.';
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO anggota (nik,nama,tempat_lahir,tanggal_lahir,jenis_kelamin,alamat,no_hp,jabatan_id) VALUES (?,?,?,?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt,"sssssssi",$nik,$nama,$tempat,$tanggal,$jk,$alamat,$no_hp,$jab);
            mysqli_stmt_execute($stmt);
            $msg = 'Anggota ditambahkan.';
        }
    }


    if (isset($_POST['save_jabatan'])) {
        $id = intval($_POST['id'] ?? 0);
        $nama = $_POST['nama_jabatan']; $des = $_POST['deskripsi'];
        if ($id>0) {
            $stmt = mysqli_prepare($conn,"UPDATE jabatan SET nama_jabatan=?,deskripsi=? WHERE id=?");
            mysqli_stmt_bind_param($stmt,"ssi",$nama,$des,$id);
            mysqli_stmt_execute($stmt);
            $msg = 'Jabatan diperbarui.';
        } else {
            $stmt = mysqli_prepare($conn,"INSERT INTO jabatan (nama_jabatan,deskripsi) VALUES (?,?)");
            mysqli_stmt_bind_param($stmt,"ss",$nama,$des);
            mysqli_stmt_execute($stmt);
            $msg = 'Jabatan ditambahkan.';
        }
    }


      if (isset($_POST['save_kegiatan'])) {
          $id = intval($_POST['id'] ?? 0);
          $nama = $_POST['nama_kegiatan']; $mulai = $_POST['tanggal_mulai']; $selesai = $_POST['tanggal_selesai']; $tempat = $_POST['tempat']; $des = $_POST['deskripsi'];
          if ($id>0) {
              $stmt = mysqli_prepare($conn,"UPDATE kegiatan SET nama_kegiatan=?,tanggal_mulai=?,tanggal_selesai=?,tempat=?,deskripsi=? WHERE id=?");
              mysqli_stmt_bind_param($stmt,"sssssi",$nama,$mulai,$selesai,$tempat,$des,$id);
              mysqli_stmt_execute($stmt);
              $msg = 'Kegiatan diperbarui.';
          } else {
              $stmt = mysqli_prepare($conn,"INSERT INTO kegiatan (nama_kegiatan,tanggal_mulai,tanggal_selesai,tempat,deskripsi) VALUES (?,?,?,?,?)");
              mysqli_stmt_bind_param($stmt,"sssss",$nama,$mulai,$selesai,$tempat,$des);
              mysqli_stmt_execute($stmt);
              $msg = 'Kegiatan ditambahkan.';
          }
      }

    if (isset($_POST['save_keuangan'])) {
        $id = intval($_POST['id'] ?? 0);
        $tanggal = $_POST['tanggal']; $tipe = $_POST['tipe']; $keterangan = $_POST['keterangan']; $jumlah = intval($_POST['jumlah']); $anggota_id = $_POST['anggota_id']?:NULL;
        if ($id>0) {
            $stmt = mysqli_prepare($conn,"UPDATE keuangan SET tanggal=?,tipe=?,keterangan=?,jumlah=?,anggota_id=? WHERE id=?");
            mysqli_stmt_bind_param($stmt,"sssiis",$tanggal,$tipe,$keterangan,$jumlah,$anggota_id,$id);
            mysqli_stmt_execute($stmt);
            $msg = 'Transaksi diperbarui.';
        } else {
            $stmt = mysqli_prepare($conn,"INSERT INTO keuangan (tanggal,tipe,keterangan,jumlah,anggota_id) VALUES (?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt,"sssii",$tanggal,$tipe,$keterangan,$jumlah,$anggota_id);
            mysqli_stmt_execute($stmt);
            $msg = 'Transaksi ditambahkan.';
        }
    }
}

if ($action === 'del' && isset($_GET['type']) && isset($_GET['id'])) {
    $id = intval($_GET['id']); $type = $_GET['type'];
    if ($type === 'anggota') mysqli_query($conn,"DELETE FROM anggota WHERE id=$id");
    if ($type === 'jabatan') mysqli_query($conn,"DELETE FROM jabatan WHERE id=$id");
    if ($type === 'kegiatan') mysqli_query($conn,"DELETE FROM kegiatan WHERE id=$id");
    if ($type === 'keuangan') mysqli_query($conn,"DELETE FROM keuangan WHERE id=$id");
    header('Location: admin.php?tab='.$_GET['tab']); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Karang Taruna</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="header">
    <h1>Karang Taruna Desa</h1>
    <a href="login.php">Logout</a>
  </header>

  <div class="container">
    <div class="hero">
      <h2>Selamat Datang</h2>
      <p>Gunakan menu di bawah untuk mengelola data organisasi Anda.</p>
    </div>

    <div class="card-grid">
      
      <div class="menu-section">
        <h3>Menu</h3>
        <ul class="menu-list">
          <li><a href="admin.php?tab=dashboard">Dashboard</a></li>
          <li><a href="admin.php?tab=anggota">Anggota</a></li>
          <li><a href="admin.php?tab=jabatan">Jabatan</a></li>
          <li><a href="admin.php?tab=kegiatan">Kegiatan</a></li>
          <li><a href="admin.php?tab=keuangan">Keuangan</a></li>
          <li><a href="admin.php?tab=laporan">Laporan</a></li>
        </ul>
      </div>

      <!-- Contoh Konten Lain -->
      <div class="card">
        <h4>Info</h4>
        <p>Informasi tambahan dapat ditambahkan di sini.</p>
      </div>
    </div>
  </div>

  <footer class="footer">
    &copy;
  </footer>

</body>
</html>

      <?php if($msg): ?><div class="alert"><?=htmlspecialchars($msg)?></div><?php endif; ?>

      <?php if($tab === 'dashboard'): ?>
        <div class="section">
          <h3>Dashboard</h3>
          <?php
            $totalAng = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM anggota"))['c'];
            $totalKeg = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as c FROM kegiatan"))['c'];
            $saldoMasuk = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(jumlah),0) as s FROM keuangan WHERE tipe='masuk'"))['s'];
            $saldoKeluar = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(jumlah),0) as s FROM keuangan WHERE tipe='keluar'"))['s'];
            $saldo = $saldoMasuk - $saldoKeluar;
          ?>
          <div class="card-grid">
            <div class="card"><strong>Anggota</strong><div style="font-size:22px"><?=$totalAng?></div></div>
            <div class="card"><strong>Kegiatan</strong><div style="font-size:22px"><?=$totalKeg?></div></div>
            <div class="card"><strong>Saldo Akhir</strong><div style="font-size:22px">Rp <?=number_format($saldo,0,',','.')?></div></div>
          </div>
        </div>

      <?php elseif($tab === 'anggota'): ?>
        <div class="section">
          <h3>Data Anggota</h3>
          <?php
            $editAng = null;
            if ($action === 'edit' && isset($_GET['id'])) {
                $id = intval($_GET['id']);
                $editAng = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM anggota WHERE id=$id LIMIT 1"));
            }
            $jabRes = mysqli_query($conn,"SELECT * FROM jabatan");
          ?>
          <form method="post">
            <input type="hidden" name="id" value="<?=htmlspecialchars($editAng['id'] ?? '')?>">
            <div class="form-row"><input class="input" name="nik" placeholder="NIK" value="<?=htmlspecialchars($editAng['nik'] ?? '')?>" required></div>
            <div class="form-row"><input class="input" name="nama" placeholder="Nama" value="<?=htmlspecialchars($editAng['nama'] ?? '')?>" required></div>
            <div class="form-row"><input class="input" name="tempat" placeholder="Tempat Lahir" value="<?=htmlspecialchars($editAng['tempat_lahir'] ?? '')?>"></div>
            <div class="form-row"><input class="input" type="date" name="tanggal" value="<?=htmlspecialchars($editAng['tanggal_lahir'] ?? '')?>"></div>
            <div class="form-row">
              <select class="input" name="jk">
                <option value="L" <?= (isset($editAng['jenis_kelamin'])&&$editAng['jenis_kelamin']=='L')?'selected':''?>>L</option>
                <option value="P" <?= (isset($editAng['jenis_kelamin'])&&$editAng['jenis_kelamin']=='P')?'selected':''?>>P</option>
              </select>
            </div>
            <div class="form-row"><input class="input" name="no_hp" placeholder="No HP" value="<?=htmlspecialchars($editAng['no_hp'] ?? '')?>"></div>
            <div class="form-row">
              <select class="input" name="jabatan">
                <option value="">-- Pilih Jabatan --</option>
                <?php while($j = mysqli_fetch_assoc($jabRes)): ?>
                  <option value="<?=$j['id']?>" <?= (isset($editAng['jabatan_id']) && $editAng['jabatan_id']==$j['id'])?'selected':''?>><?=htmlspecialchars($j['nama_jabatan'])?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="form-row"><textarea class="input" name="alamat" placeholder="Alamat"><?=htmlspecialchars($editAng['alamat'] ?? '')?></textarea></div>
            <div class="form-row"><button class="button" name="save_anggota">Simpan Anggota</button></div>
          </form>

          <table class="table">
            <tr><th>No</th><th>NIK</th><th>Nama</th><th>Jabatan</th><th>No HP</th><th>Aksi</th></tr>
            <?php
             $q = mysqli_query($conn,"SELECT a.*, j.nama_jabatan FROM anggota a LEFT JOIN jabatan j ON a.jabatan_id=j.id ORDER BY a.id DESC");
             $i=1;
             while($r = mysqli_fetch_assoc($q)){
               echo "<tr><td>{$i}</td><td>".htmlspecialchars($r['nik'])."</td><td>".htmlspecialchars($r['nama'])."</td><td>".htmlspecialchars($r['nama_jabatan'])."</td><td>".htmlspecialchars($r['no_hp'])."</td>
               <td><a class='small-btn' href='admin.php?tab=anggota&action=edit&id={$r['id']}'>Edit</a> <a class='small-btn' href='admin.php?tab=anggota&action=del&type=anggota&id={$r['id']}' onclick='return confirm(\"Hapus?\")'>Hapus</a></td></tr>";
               $i++;
             }
            ?>
          </table>
        </div>

      <?php elseif($tab === 'jabatan'): ?>
        <div class="section">
          <h3>Data Jabatan</h3>
          <?php
            $editJ = null;
            if ($action === 'edit' && isset($_GET['id'])) {
                $editJ = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM jabatan WHERE id=".intval($_GET['id'])." LIMIT 1"));
            }
          ?>
          <form method="post">
            <input type="hidden" name="id" value="<?=htmlspecialchars($editJ['id'] ?? '')?>">
            <div class="form-row"><input class="input" name="nama_jabatan" placeholder="Nama Jabatan" value="<?=htmlspecialchars($editJ['nama_jabatan'] ?? '')?>" required></div>
            <div class="form-row"><textarea class="input" name="deskripsi" placeholder="Deskripsi"><?=htmlspecialchars($editJ['deskripsi'] ?? '')?></textarea></div>
            <div class="form-row"><button class="button" name="save_jabatan">Simpan Jabatan</button></div>
          </form>

          <table class="table">
            <tr><th>No</th><th>Jabatan</th><th>Deskripsi</th><th>Aksi</th></tr>
            <?php $q = mysqli_query($conn,"SELECT * FROM jabatan ORDER BY id DESC"); $i=1;
            while($r=mysqli_fetch_assoc($q)){
              echo "<tr><td>$i</td><td>".htmlspecialchars($r['nama_jabatan'])."</td><td>".htmlspecialchars($r['deskripsi'])."</td>
              <td><a class='small-btn' href='admin.php?tab=jabatan&action=edit&id={$r['id']}'>Edit</a> <a class='small-btn' href='admin.php?tab=jabatan&action=del&type=jabatan&id={$r['id']}' onclick='return confirm(\"Hapus?\")'>Hapus</a></td></tr>";
              $i++;
            } ?>
          </table>
        </div>

      <?php elseif($tab === 'kegiatan'): ?>
        <div class="section">
          <h3>Data Kegiatan</h3>
          <?php
            $editK = null;
            if ($action === 'edit' && isset($_GET['id'])) {
                $editK = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM kegiatan WHERE id=".intval($_GET['id'])." LIMIT 1"));
            }
          ?>
          <form method="post">
            <input type="hidden" name="id" value="<?=htmlspecialchars($editK['id'] ?? '')?>">
            <div class="form-row"><input class="input" name="nama_kegiatan" placeholder="Nama Kegiatan" value="<?=htmlspecialchars($editK['nama_kegiatan'] ?? '')?>" required></div>
            <div class="form-row"><input class="input" type="date" name="tanggal_mulai" value="<?=htmlspecialchars($editK['tanggal_mulai'] ?? '')?>"></div>
            <div class="form-row"><input class="input" type="date" name="tanggal_selesai" value="<?=htmlspecialchars($editK['tanggal_selesai'] ?? '')?>"></div>
            <div class="form-row"><input class="input" name="tempat" placeholder="Tempat" value="<?=htmlspecialchars($editK['tempat'] ?? '')?>"></div>
            <div class="form-row"><textarea class="input" name="deskripsi" placeholder="Deskripsi"><?=htmlspecialchars($editK['deskripsi'] ?? '')?></textarea></div>
            <div class="form-row"><button class="button" name="save_kegiatan">Simpan Kegiatan</button></div>
          </form>

          <table class="table">
            <tr><th>No</th><th>Nama</th><th>Mulai</th><th>Selesai</th><th>Tempat</th><th>Aksi</th></tr>
            <?php $q=mysqli_query($conn,"SELECT * FROM kegiatan ORDER BY tanggal_mulai DESC"); $i=1;
            while($r=mysqli_fetch_assoc($q)){
              echo "<tr><td>$i</td><td>".htmlspecialchars($r['nama_kegiatan'])."</td><td>".htmlspecialchars($r['tanggal_mulai'])."</td><td>".htmlspecialchars($r['tanggal_selesai'])."</td><td>".htmlspecialchars($r['tempat'])."</td>
              <td><a class='small-btn' href='admin.php?tab=kegiatan&action=edit&id={$r['id']}'>Edit</a> <a class='small-btn' href='admin.php?tab=kegiatan&action=del&type=kegiatan&id={$r['id']}' onclick='return confirm(\"Hapus?\")'>Hapus</a></td></tr>";
              $i++;
            } ?>
          </table>
        </div>

      <?php elseif($tab === 'keuangan'): ?>
        <div class="section">
          <h3>Data Keuangan</h3>
          <?php
            $editF = null;
            if ($action === 'edit' && isset($_GET['id'])) {
                $editF = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM keuangan WHERE id=".intval($_GET['id'])." LIMIT 1"));
            }
            $anggList = mysqli_query($conn,"SELECT id,nama FROM anggota ORDER BY nama");
          ?>
          <form method="post">
            <input type="hidden" name="id" value="<?=htmlspecialchars($editF['id'] ?? '')?>">
            <div class="form-row"><input class="input" type="date" name="tanggal" value="<?=htmlspecialchars($editF['tanggal'] ?? date('Y-m-d'))?>"></div>
            <div class="form-row">
              <select class="input" name="tipe">
                <option value="masuk" <?= (isset($editF['tipe']) && $editF['tipe']=='masuk')?'selected':''?>>Masuk</option>
                <option value="keluar" <?= (isset($editF['tipe']) && $editF['tipe']=='keluar')?'selected':''?>>Keluar</option>
              </select>
            </div>
            <div class="form-row"><input class="input" name="keterangan" placeholder="Keterangan" value="<?=htmlspecialchars($editF['keterangan'] ?? '')?>"></div>
            <div class="form-row"><input class="input" name="jumlah" type="number" placeholder="Jumlah" value="<?=htmlspecialchars($editF['jumlah'] ?? '')?>"></div>
            <div class="form-row">
              <select class="input" name="anggota_id">
                <option value="">(opsional) Pilih anggota terkait</option>
                <?php while($a = mysqli_fetch_assoc($anggList)): ?>
                  <option value="<?=$a['id']?>" <?= (isset($editF['anggota_id']) && $editF['anggota_id']==$a['id'])?'selected':''?>><?=htmlspecialchars($a['nama'])?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="form-row"><button class="button" name="save_keuangan">Simpan Transaksi</button></div>
          </form>

          <table class="table">
            <tr><th>No</th><th>Tanggal</th><th>Jenis</th><th>Keterangan</th><th>Jumlah</th><th>Aksi</th></tr>
            <?php $q=mysqli_query($conn,"SELECT k.*, a.nama as nama_anggota FROM keuangan k LEFT JOIN anggota a ON k.anggota_id=a.id ORDER BY tanggal DESC"); $i=1;
            while($r=mysqli_fetch_assoc($q)){
              echo "<tr><td>$i</td><td>".htmlspecialchars($r['tanggal'])."</td><td>".htmlspecialchars($r['tipe'])."</td><td>".htmlspecialchars($r['keterangan'])."</td><td>Rp ".number_format($r['jumlah'],0,',','.')."</td>
              <td><a class='small-btn' href='admin.php?tab=keuangan&action=edit&id={$r['id']}'>Edit</a> <a class='small-btn' href='admin.php?tab=keuangan&action=del&type=keuangan&id={$r['id']}' onclick='return confirm(\"Hapus?\")'>Hapus</a></td></tr>";
              $i++;
            } ?>
          </table>
        </div>

      <?php elseif($tab === 'laporan'): ?>
        <div class="section">
          <h3>Laporan</h3>
          <h4>Laporan Anggota</h4>
          <table class="table"><tr><th>No</th><th>NIK</th><th>Nama</th><th>Jabatan</th></tr>
            <?php $q=mysqli_query($conn,"SELECT a.*, j.nama_jabatan FROM anggota a LEFT JOIN jabatan j ON a.jabatan_id=j.id ORDER BY a.nama"); $i=1;
            while($r=mysqli_fetch_assoc($q)) echo "<tr><td>$i</td><td>".htmlspecialchars($r['nik'])."</td><td>".htmlspecialchars($r['nama'])."</td><td>".htmlspecialchars($r['nama_jabatan'])."</td></tr>",$i++;?>
          </table>

          <h4 style="margin-top:16px">Laporan Keuangan (Rekap)</h4>
          <?php
            $in = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(jumlah),0) as s FROM keuangan WHERE tipe='masuk'"))['s'];
            $out = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(jumlah),0) as s FROM keuangan WHERE tipe='keluar'"))['s'];
          ?>
          <table class="table" style="width:60%"><tr><td>Total Pemasukan</td><td>Rp <?=number_format($in,0,',','.')?></td></tr>
            <tr><td>Total Pengeluaran</td><td>Rp <?=number_format($out,0,',','.')?></td></tr>
            <tr><td><strong>Saldo Akhir</strong></td><td><strong>Rp <?=number_format($in-$out,0,',','.')?></strong></td></tr></table>
        </div>
      <?php endif; ?>
    </main>
  </div>
</body>
</html>
