<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$pdo = new PDO('mysql:host=localhost;dbname=smartcampus;charset=utf8mb4', 'root', '', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
const STATUS = ['Diajukan', 'Diproses', 'Selesai', 'Ditolak'];
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function user() { return $_SESSION['u'] ?? null; }
function need(...$roles) {
  if (!user()) { header('Location: index.php'); exit; }
  if ($roles && !in_array(user()['role'], $roles)) { http_response_code(403); exit('Akses ditolak'); }
}
function csrf() { return $_SESSION['t'] ??= bin2hex(random_bytes(16)); }
function chk() { if (!hash_equals(csrf(), $_POST['t'] ?? '')) { http_response_code(400); exit('Token tidak valid'); } }
function scope() { return user()['role'] === 'Admin' ? '' : 'WHERE r.user_id=' . (int)user()['id']; }
