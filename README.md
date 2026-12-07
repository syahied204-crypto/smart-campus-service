# Smart Campus Service
PHP native + MySQL + HTML/CSS/JavaScript.

## Instalasi
1. Buat database kosong `smartcampus` (phpMyAdmin).
2. Sesuaikan host/user/password di `config.php` (di hosting, pakai kredensial dari panel hosting dan nama database dari hosting).
3. Salin folder ke `htdocs` / `public_html`, buka `/install.php` sekali, lalu **hapus** `install.php`.
4. Login: `admin@kampus.ac.id`, `dosen@kampus.ac.id`, `mhs@kampus.ac.id` – sandi `password123` (segera ganti).

## Struktur
`config.php` koneksi & helper · `index/register/logout.php` autentikasi · `dashboard.php` pengajuan, statistik, update status · `users.php` hak akses · `api.php` + `app.js` real-time & notifikasi · `export.php` PDF · `docs/` UML.
