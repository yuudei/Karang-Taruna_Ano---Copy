<?php
require 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Karang Taruna - Visi & Misi</title>
    <link rel="stylesheet" href= "style.css">
</head>
<body>
    <header class="header">
    <h1>Karang Taruna Desa</h1>
    <a href="login.php">Login</a>
  </header>

  <main class="container"> 
    <section class="hero">
      <h2>Visi & Misi Karang Taruna</h2>
      <p class="note">Membangun generasi muda yang kreatif, peduli sosial, dan berdaya guna untuk kemajuan desa.</p>
    </section>

    <section class="card-grid" style="margin-bottom:18px; align-items:stretch;">
      <div class="card">
        <h3 style="margin-top:0;color:var(--primary)">Visi</h3>
        <p>
          Menjadi katalisator pemberdayaan pemuda desa yang inovatif dan berperan aktif dalam pembangunan
          sosial-ekonomi, lingkungan, dan kebudayaan untuk mewujudkan masyarakat desa yang mandiri dan sejahtera.
        </p>
      </div>

      <div class="card">
        <h3 style="margin-top:0;color:var(--primary)">Misi</h3>
        <ol style="margin-top:8px;padding-left:18px;color:var(--text);line-height:1.6">
          <li>Mendorong partisipasi pemuda dalam kegiatan sosial, pendidikan, dan kewirausahaan.</li>
          <li>Mengembangkan program pelatihan keterampilan dan kewirausahaan lokal.</li>
          <li>Menggalang gotong-royong untuk solusi masalah lingkungan dan kemasyarakatan.</li>
          <li>Memperkuat jaringan kerjasama dengan pemangku kepentingan desa dan organisasi lain.</li>
        </ol>
      </div>
    </section>

    <section class="section">
      <h3>Program Unggulan</h3>
      <div class="card-grid">
        <div class="card">
          <h4 style="margin:0 0 8px 0;color:var(--primary)">Pelatihan Skill</h4>
          <p class="note">Pertandingan E-sport dan pelatihan game untuk meningkatkan keterampilan digital pemuda.</p>
        </div>
        <div class="card">
          <h4 style="margin:0 0 8px 0;color:var(--primary)">Aksi Sosial</h4>
          <p class="note">Kegiatan bakti sosial, penggalangan bantuan, dan program kepedulian lingkungan.</p>
        </div>
        <div class="card">
          <h4 style="margin:0 0 8px 0;color:var(--primary)">Kreativitas & Budaya</h4>
          <p class="note">Festival, seni, dan kegiatan kebudayaan untuk melestarikan nilai lokal sekaligus mengembangkan kreativitas.</p>
        </div>
      </div>
    </section>

    <section class="section">
      <h3>Hubungi Kami</h3>
      <p class="note">Ingin bergabung atau bertanya lebih lanjut? Hubungi kami melalui email dan nomer telepon atau datang langsung ke kantor Desa.</p>
      <div style="margin-top:12px; display:flex; gap:12px; flex-wrap:wrap;">
        <div class="card" style="flex:1;min-width:220px;">
          <strong>Email</strong>
          <div class="note">karangtaruna@gmail.com</div>
        </div>
        <div class="card" style="flex:1;min-width:220px;">
          <strong>Alamat</strong>
          <div class="note">Balai Desa, Jalan Ke Surga No.1</div>
        </div>
      </div>
    </section>

    <footer class="footer">Kontak: 081234567899 | © <?=date('Y')?></footer>
  </main>
</body>
</html>
