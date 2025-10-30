<?php
include 'db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $nama     = trim($_POST['nama']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];
    if ($username == "" || $nama == "" || $password == "" || $confirm == "") {
        $message = "<p class='error'>Semua kolom wajib diisi!</p>";
    } elseif ($password !== $confirm) {
        $message = "<p class='error'>Konfirmasi password tidak cocok!</p>";
    } else {

        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username=? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($res) > 0) {
            $message = "<p class='error'>Username sudah digunakan!</p>";
        } else {
    
            $hash = md5($password); 

            $stmtAnggota = mysqli_prepare($conn, "
                INSERT INTO anggota (nik, nama, jenis_kelamin, alamat) 
                VALUES ('-', ?, 'L', '-')
            ");
            mysqli_stmt_bind_param($stmtAnggota, "s", $nama);
            mysqli_stmt_execute($stmtAnggota);
            $anggota_id = mysqli_insert_id($conn); 

            $stmtUser = mysqli_prepare($conn, "
                INSERT INTO users (username, password, role, anggota_id) 
                VALUES (?, ?, 'anggota', ?)
            ");
            mysqli_stmt_bind_param($stmtUser, "ssi", $username, $hash, $anggota_id);

            if (mysqli_stmt_execute($stmtUser)) {
                $message = "<p class='success'>
                    Registrasi berhasil! Silakan <a href='login.php'>login</a>.
                </p>";
            } else {
                $message = "<p class='error'>Terjadi kesalahan saat menyimpan data user!</p>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi - Karang Taruna</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-page">
    <div class="login-box">
      <h2 class="login-title">Form Registrasi</h2>
      <?= $message ?>

     <form method="POST">
       <div class="form-row">
         <label>Nama Lengkap</label>
         <input type="text" name="nama" class="input" required>
       </div>

       <div class="form-row">
         <label>Username</label>
         <input type="text" name="username" class="input" required>
       </div>

       <div class="form-row">
         <label>Password</label>
         <input type="password" name="password" class="input" required>
       </div>

       <div class="form-row">
         <label>Konfirmasi Password</label>
         <input type="password" name="confirm" class="input" required>
       </div>

      <div class="form-row center">
        <button type="submit" class="button">Daftar</button>
      </div>
     </form>

    <p class="register-note">
      Sudah punya akun? <a class="link-register" href="login.php">Login di sini</a>
    </p>
    </div>
  </div>
</body>
</html>
