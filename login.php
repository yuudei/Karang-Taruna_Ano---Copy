<?php
session_start();
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Isi username & password.';
    } else {
        $pwd = md5($password);

        $stmt = mysqli_prepare($conn, "
            SELECT id, username, role, anggota_id 
            FROM users 
            WHERE username = ? AND password = ? 
            LIMIT 1
        ");
        mysqli_stmt_bind_param($stmt, "ss", $username, $pwd);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($res)) {
            $_SESSION['user'] = $row;
            if ($row['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: user.php');
            }
            exit;
        } else {
            $error = 'Login gagal: username atau password salah.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login - Karang Taruna</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="login-page">
    <div class="login-box">
      <h3 class="login-title">Login Karang Taruna</h3>

      <?php if($error): ?>
        <div class="error" role="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="post" style="margin-top:12px">
        <div class="form-row">
          <input class="input" name="username" placeholder="Username" required autofocus>
        </div>
        <div class="form-row">
          <input class="input" name="password" type="password" placeholder="Password" required>
        </div>
        <div class="form-row">
          <div class="form-row center">
            <button class="button" type="submit">Masuk</button>
          </div>
        </div>
      </form>

      <p class="register-note">
        Belum punya akun?
        <a class="link-register" href="register.php">Daftar di sini</a>
      </p>
    </div>
  </div>
</body>
</html>
