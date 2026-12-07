<?php require 'config.php'; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $role=in_array($_POST['role'],['Dosen','Mahasiswa'])?$_POST['role']:'Mahasiswa';
  if (strlen($_POST['password'])<8) $err='Kata sandi minimal 8 karakter.';
  else try { $pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)')->execute([trim($_POST['name']),trim($_POST['email']),password_hash($_POST['password'],PASSWORD_DEFAULT),$role]); header('Location: index.php'); exit; }
  catch (PDOException $x) { $err='Email sudah terdaftar.'; }
}
include 'header.php'; ?>
<form method="post" class="box narrow"><h1>Daftar akun</h1><?php if($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>
<label>Nama<input name="name" required></label><label>Email<input type="email" name="email" required></label>
<label>Kata sandi<input type="password" name="password" required></label>
<label>Peran<select name="role"><option>Mahasiswa</option><option>Dosen</option></select></label><button>Daftar</button></form><?php include 'footer.php';
