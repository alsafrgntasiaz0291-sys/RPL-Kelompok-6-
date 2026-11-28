<?php
session_start();
require 'config/koneksi.php';
if (isset($_SESSION['user'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = ['id'=>$user['id_user'], 'username'=>$user['username'], 'nama'=>$user['nama'], 'role'=>$user['role']];
        header('Location: index.php'); exit;
    } else $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login | Kas Kelas</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><section class="login-brand"><div><h1>Kas Kelas</h1><p>Kelola kas kelas jadi lebih<br>mudah dan transparan.</p></div></section><section class="login-side"><form class="login-box" method="post"><h2>Masuk</h2><p>Silakan login untuk melanjutkan</p><?php if($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?><div class="field"><label>Username</label><input name="username" required placeholder="Masukkan username"></div><div class="field"><label>Password</label><input type="password" name="password" required placeholder="Masukkan password"></div><button class="btn" type="submit">Masuk</button><p style="margin:14px 0 0">Akun awal: <b>admin</b> / <b>admin123</b></p></form></section></body></html>
