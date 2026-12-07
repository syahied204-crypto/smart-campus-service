<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Smart Campus Service</title><link rel="stylesheet" href="style.css"></head><body>
<?php if (user()): ?>
<header><strong>Smart Campus Service</strong>
<nav><a href="dashboard.php">Layanan</a><?php if (user()['role']==='Admin'): ?><a href="users.php">Pengguna</a><?php endif; ?>
<a href="export.php">Ekspor PDF</a><a href="#" id="bell">Notifikasi <span id="badge" hidden>0</span></a>
<a href="logout.php"><?= e(user()['name']) ?> (<?= e(user()['role']) ?>) · Keluar</a></nav></header>
<div id="toasts"></div><script src="app.js" defer></script>
<?php endif; ?><main>
