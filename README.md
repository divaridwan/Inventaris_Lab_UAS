# Sistem Peminjaman Barang Lab - Inventaris Labkom

UAS Pengembangan Aplikasi Web (IT23310) - Kelompok 6
Dosen Pengampu: Abdul Malik, S.Kom., M.Cs.

## Anggota Kelompok
- A. Kayla Candra - IK2511032 - Antarmuka & Pengujian Pengguna
- Amelia Agestina - IK2511016 - Server & API
- Diva Ridwan - IK2511023 - Basis Data & Integrasi
- Nurul Fatimah Az-Zahra - IK2511031 - Antarmuka & Dokumentasi
- Reskia - IK2511060 - Pengujian & Rilis / Deployment

## Masalah & Solusi
Peminjaman alat lab masih dicatat manual, rawan stok tidak akurat.
Solusi: Aplikasi web untuk ajukan pinjam, setujui/tolak oleh petugas, kurangi stok saat diserahkan, dan pulihkan stok saat kembali.

## Fitur Utama
- Login berbasis peran (Petugas / Peminjam)
- Daftar barang + stok real-time + pencarian
- Ajukan peminjaman (validasi tanggal & jumlah)
- Persetujuan petugas: Disetujui / Ditolak
- Pengembalian: status Selesai, stok kembali
- Riwayat peminjaman, tetap tersimpan setelah refresh
- Responsif di desktop & ponsel

## Teknologi
Laravel (PHP), MySQL, HTML/CSS/JS, RESTful API (JSON), Git/GitHub

## Cara Menjalankan (Local - XAMPP)
1. git clone https://github.com/divaridwan/Inventaris_Lab_UAS.git
2. cd Inventaris_Lab_UAS
3. composer install
4. cp .env.example .env
5. C:\xampp\php\php.exe artisan key:generate
6. C:\xampp\php\php.exe artisan migrate --seed
7. Copy-Item app\Models\frontend.html public\frontend.html
8. C:\xampp\php\php.exe artisan serve
9. Buka: http://127.0.0.1:8000/frontend.html

## Akun Uji
- Petugas: admin@test.com
- Peminjam: user@test.com
- Password akun uji dibagikan secara privat via Edlink / ke dosen, tidak ditulis di repo publik.

## Kontrak API
- POST /api/login -> 200 + token, 401 kalau salah
- GET /api/items -> 200 JSON, 401 tanpa token
- POST /api/loans -> 201 Menunggu, 422 isian salah, 409 stok habis
- POST /api/loans/{id}/approve -> 200 Disetujui, 403 bukan petugas
- POST /api/loans/{id}/return -> 200 Selesai, 403 bukan petugas

## Pengujian
Tabel U01-U08 ada di Laporan (PDF). Uji pengguna: 1 peserta di luar tim.

## Deployment
URL Aplikasi: (isi setelah deploy ke Railway)
Versi Rilis: v1.0.0
