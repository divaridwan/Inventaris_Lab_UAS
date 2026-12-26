# Inventaris Lab - Sistem Peminjaman Barang Lab

UAS Pengembangan Web - Kelompok 6
Universitas Teknologi Sumbawa

## Link Repo
https://github.com/divaridwan/Inventaris_Lab_UAS

## Fitur
- Login / Register (Admin, Petugas, User)
- CRUD Barang, Kategori, Lokasi
- Peminjaman Barang (User pinjam, Admin/Petugas setujui, Kembalikan)
- Dashboard dengan statistik
- API RESTful + Frontend HTML

## Cara Menjalankan
1. Clone repo ini
2. Copy `.env.example` jadi `.env`
3. Buat database `inventaris_labkom` di phpMyAdmin, import file `inventaris_labkom (2).sql`
4. Jalankan di terminal:
```bash
composer install
php artisan key:generate
php artisan serve