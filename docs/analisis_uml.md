# Analisis Kebutuhan & UML – Smart Campus Service

## Kebutuhan fungsional
| Kode | Kebutuhan |
|---|---|
| F1 | Registrasi, login, logout; sandi di-hash (bcrypt) |
| F2 | Hak akses 3 peran: Admin (kelola semua, ubah peran), Dosen & Mahasiswa (ajukan & lihat milik sendiri) |
| F3 | Pengajuan layanan (surat keterangan, permohonan data, pengaduan, dll.) |
| F4 | Tracking status real-time (polling JavaScript 5 detik) |
| F5 | Notifikasi (JavaScript) saat pengajuan baru / status berubah |
| F6 | Dashboard statistik per status |
| F7 | Ekspor laporan PDF dengan PHP |

Non-fungsional: prepared statement (anti SQL injection), `htmlspecialchars` (anti XSS), token CSRF, responsif.

## Use Case
```mermaid
flowchart LR
 M([Mahasiswa]) --> A1(Login) & A2(Ajukan layanan) & A3(Lihat status) & A4(Terima notifikasi) & A5(Ekspor PDF)
 D([Dosen]) --> A1 & A2 & A3 & A4 & A5
 AD([Admin]) --> A1 & B1(Proses & ubah status) & B2(Kelola hak akses) & A4 & A5 & B3(Lihat dashboard semua data)
```

## Activity (pengajuan layanan)
```mermaid
flowchart TD
 S((Mulai)) --> L[Login] --> F[Isi form pengajuan] --> K[Simpan, status Diajukan] --> N1[Notifikasi ke Admin]
 N1 --> P[Admin memproses] --> Q{Keputusan}
 Q -->|Setuju| OK[Status Selesai] --> N2[Notifikasi ke pemohon] --> E((Selesai))
 Q -->|Tolak| NO[Status Ditolak + catatan] --> N2
```

## Class
```mermaid
classDiagram
 class User{id name email password role}
 class Service{id name}
 class Request{id description status note created_at}
 class Notification{id message is_read created_at}
 User "1" --> "*" Request : mengajukan
 Service "1" --> "*" Request : jenis
 User "1" --> "*" Notification : menerima
```
