<?php // Jalankan sekali, lalu HAPUS file ini.
require 'config.php';
$pdo->exec("CREATE TABLE IF NOT EXISTS users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(100) UNIQUE,password VARCHAR(255),role ENUM('Admin','Dosen','Mahasiswa') DEFAULT 'Mahasiswa')");
$pdo->exec("CREATE TABLE IF NOT EXISTS services(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100))");
$pdo->exec("CREATE TABLE IF NOT EXISTS requests(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,service_id INT,description TEXT,status ENUM('Diajukan','Diproses','Selesai','Ditolak') DEFAULT 'Diajukan',note VARCHAR(255) DEFAULT '',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id),FOREIGN KEY(service_id) REFERENCES services(id))");
$pdo->exec("CREATE TABLE IF NOT EXISTS notifications(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,message VARCHAR(255),is_read TINYINT DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id))");
if (!$pdo->query("SELECT COUNT(*) FROM services")->fetchColumn())
  foreach (['Surat keterangan aktif kuliah','Permohonan data akademik','Pengaduan / keluhan fasilitas','Surat rekomendasi','Legalisir dokumen'] as $s)
    $pdo->prepare("INSERT INTO services(name) VALUES(?)")->execute([$s]);
if (!$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn())
  foreach ([['Administrator','admin@kampus.ac.id','Admin'],['Dosen Contoh','dosen@kampus.ac.id','Dosen'],['Mahasiswa Contoh','mhs@kampus.ac.id','Mahasiswa']] as $u)
    $pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)")->execute([$u[0],$u[1],password_hash('password123',PASSWORD_DEFAULT),$u[2]]);
echo 'Instalasi selesai. Login: admin@kampus.ac.id / password123. Hapus install.php sekarang.';
