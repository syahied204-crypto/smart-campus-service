<?php require 'config.php'; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $s=$pdo->prepare('SELECT * FROM users WHERE email=?'); $s->execute([trim($_POST['email'])]); $u=$s->fetch();
  if ($u && password_verify($_POST['password'],$u['password'])) { session_regenerate_id(true); $_SESSION['u']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role']]; header('Location: dashboard.php'); exit; }
  $err='Email atau kata sandi salah.';
}
include 'header.php'; ?>
<form method="post" class="box narrow"><h1>Masuk</h1><?php if($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
<label>Email<input type="email" name="email" required></label><label>Kata sandi<input type="password" name="password" required></label>
<button>Masuk</button><p><a href="register.php">Belum punya akun? Daftar</a></p></form><?php include 'footer.php';
