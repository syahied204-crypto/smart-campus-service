<?php require 'config.php'; need(); $u=user();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  chk();
  if ($_POST['do']==='new' && $u['role']!=='Admin') {
    $pdo->prepare('INSERT INTO requests(user_id,service_id,description) VALUES(?,?,?)')->execute([$u['id'],(int)$_POST['service_id'],trim($_POST['description'])]);
    $a=$pdo->query("SELECT id FROM users WHERE role='Admin'")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($a as $id) $pdo->prepare('INSERT INTO notifications(user_id,message) VALUES(?,?)')->execute([$id,'Pengajuan baru dari '.$u['name']]);
  }
  if ($_POST['do']==='update' && $u['role']==='Admin' && in_array($_POST['status'],STATUS)) {
    $id=(int)$_POST['id'];
    $pdo->prepare('UPDATE requests SET status=?,note=? WHERE id=?')->execute([$_POST['status'],trim($_POST['note']),$id]);
    $o=$pdo->prepare('SELECT user_id FROM requests WHERE id=?'); $o->execute([$id]);
    $pdo->prepare('INSERT INTO notifications(user_id,message) VALUES(?,?)')->execute([$o->fetchColumn(),"Pengajuan #$id kini berstatus {$_POST['status']}"]);
  }
  header('Location: dashboard.php'); exit;
}
$rows=$pdo->query('SELECT r.*,s.name service,us.name uname FROM requests r JOIN services s ON s.id=r.service_id JOIN users us ON us.id=r.user_id '.scope().' ORDER BY r.id DESC')->fetchAll();
$services=$pdo->query('SELECT * FROM services')->fetchAll();
include 'header.php'; ?>
<h1>Dashboard</h1>
<section id="stats"><?php foreach (STATUS as $s): ?><div class="stat"><span data-stat="<?= $s ?>">0</span><?= $s ?></div><?php endforeach; ?></section>
<div id="bars"></div>
<?php if ($u['role']!=='Admin'): ?>
<form method="post" class="box"><h2>Ajukan layanan</h2><input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="do" value="new">
<label>Jenis layanan<select name="service_id"><?php foreach($services as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select></label>
<label>Keterangan<textarea name="description" required></textarea></label><button>Kirim pengajuan</button></form>
<?php endif; ?>
<h2>Daftar pengajuan</h2>
<div class="scroll"><table><tr><th>#</th><th>Pemohon</th><th>Layanan</th><th>Keterangan</th><th>Status</th><th>Catatan</th><th>Tanggal</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><?= e($r['uname']) ?></td><td><?= e($r['service']) ?></td><td><?= e($r['description']) ?></td>
<?php if ($u['role']==='Admin'): ?><td colspan="2"><form method="post" class="inline"><input type="hidden" name="t" value="<?= csrf() ?>"><input type="hidden" name="do" value="update"><input type="hidden" name="id" value="<?= $r['id'] ?>">
<select name="status"><?php foreach(STATUS as $s): ?><option <?= $s===$r['status']?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select><input name="note" value="<?= e($r['note']) ?>" placeholder="Catatan"><button>Simpan</button></form></td>
<?php else: ?><td><b class="st st-<?= $r['status'] ?>" data-req="<?= $r['id'] ?>"><?= $r['status'] ?></b></td><td><?= e($r['note']) ?></td><?php endif; ?>
<td><?= $r['created_at'] ?></td></tr><?php endforeach; if(!$rows): ?><tr><td colspan="7">Belum ada pengajuan.</td></tr><?php endif; ?></table></div>
<?php include 'footer.php';
