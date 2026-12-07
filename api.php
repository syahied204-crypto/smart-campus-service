<?php require 'config.php'; need(); header('Content-Type: application/json'); $id=(int)user()['id'];
if (($_GET['a']??'')==='read') $pdo->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?')->execute([$id]);
$n=$pdo->prepare('SELECT id,message FROM notifications WHERE user_id=? AND is_read=0 ORDER BY id'); $n->execute([$id]);
echo json_encode(['notif'=>$n->fetchAll(),
 'stats'=>$pdo->query('SELECT r.status,COUNT(*) FROM requests r '.scope().' GROUP BY r.status')->fetchAll(PDO::FETCH_KEY_PAIR),
 'reqs'=>$pdo->query('SELECT r.id,r.status FROM requests r '.scope())->fetchAll()]);
