<?php require 'config.php'; need('Admin');
if ($_SERVER['REQUEST_METHOD']==='POST') { chk();
  if (in_array($_POST['role'],['Admin','Dosen','Mahasiswa'])) $pdo->prepare('UPDATE users SET role=? WHERE id=?')->execute([$_POST['role'],(int)$_POST['id']]);
  header('Location: users.php'); exit; }
include 'header.php'; ?><h1>Hak akses pengguna</h1><table><tr><th>Nama</th><th>Email</th><th>Peran</th></tr>
<?php foreach ($pdo->query('SELECT * FROM users')->fetchAll() as $x): ?><tr><td><?= e($x['name']) ?></td><td><?= e($x['email']) ?></td><td>
<form method="post" class="inline"><input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= $x['id'] ?>">
<select name="role"><?php foreach(['Admin','Dosen','Mahasiswa'] as $r): ?><option <?= $r===$x['role']?'selected':'' ?>><?= $r ?></option><?php endforeach; ?></select><button>Ubah</button></form></td></tr><?php endforeach; ?></table>
<?php include 'footer.php';
