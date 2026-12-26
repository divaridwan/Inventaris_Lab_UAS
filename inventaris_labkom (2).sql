-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Des 2026 pada 13.44
-- Versi server: 10.11.20-MariaDB
-- Versi PHP: 8.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `inventaris_labkom`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_barang` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `lokasi_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 0,
  `kondisi` enum('baik','rusak_ringan','rusak_berat') NOT NULL DEFAULT 'baik',
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barangs`
--

INSERT INTO `barangs` (`id`, `kode_barang`, `nama`, `kategori_id`, `lokasi_id`, `jumlah`, `kondisi`, `foto`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'BRG-001', 'PC Desktop Praktikum', 1, 1, 21, 'baik', NULL, 'Unit komputer untuk praktikum mahasiswa', '2026-12-11 12:11:49', '2026-12-26 04:40:25'),
(2, 'LP-001', 'Laptop', 1, 1, 5, 'baik', NULL, NULL, '2026-12-26 03:04:39', '2026-12-26 03:04:39'),
(3, 'PRJ-001', 'Proyektor', 1, 1, 0, 'baik', NULL, NULL, '2026-12-26 03:09:50', '2026-12-26 03:28:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Komputer & PC', 'Perangkat komputer desktop, monitor, dan aksesoris utama', '2026-12-11 12:11:49', '2026-12-11 12:11:49'),
(2, 'Jaringan & Kabel', 'Switch, router, access point, dan kabel LAN', '2026-12-11 12:11:49', '2026-12-11 12:11:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lokasis`
--

CREATE TABLE `lokasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(10) NOT NULL,
  `nama_ruang` varchar(255) NOT NULL,
  `gedung` varchar(255) DEFAULT NULL,
  `lantai` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `lokasis`
--

INSERT INTO `lokasis` (`id`, `kode`, `nama_ruang`, `gedung`, `lantai`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'LAB-01', 'Laboratorium Komputer 1', 'Gedung Utama', '2', 'Ruang praktikum utama', '2026-12-11 12:11:49', '2026-12-11 12:11:49'),
(2, 'LAB-02', 'Laboratorium Komputer 2', 'Gedung Utama', '2', 'Ruang praktikum jaringan', '2026-12-11 12:11:49', '2026-12-11 12:11:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_27_060021_create_lokasis_table', 1),
(5, '2026_11_27_060215_create_kategoris_table', 1),
(6, '2026_11_27_090000_create_barangs_table', 1),
(7, '2026_11_30_112927_create_peminjamen_table', 1),
(8, '2026_12_01_031152_add_role_to_users_table', 1),
(9, '2026_12_01_041154_create_personal_access_tokens_table', 1),
(10, '2026_12_11_090358_create_mutasis_table', 1),
(11, '2026_12_19_031233_fix_status_enum_peminjaman', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `mutasis`
--

CREATE TABLE `mutasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `lokasi_asal_id` bigint(20) UNSIGNED NOT NULL,
  `lokasi_tujuan_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `alasan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah_pinjam` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `tanggal_kembali_aktual` date DEFAULT NULL,
  `status` enum('Menunggu','Disetujui','Ditolak','Selesai') DEFAULT 'Menunggu',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `barang_id`, `user_id`, `jumlah_pinjam`, `tanggal_pinjam`, `tanggal_kembali`, `tanggal_kembali_aktual`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 1, '2026-12-26', '2026-12-27', NULL, 'Selesai', NULL, '2026-12-26 03:38:27', '2026-12-26 03:53:05'),
(2, 1, 6, 1, '2026-12-26', '2026-12-27', NULL, 'Ditolak', NULL, '2026-12-26 04:08:36', '2026-12-26 04:10:11'),
(3, 1, 6, 1, '2026-12-26', '2026-12-27', NULL, 'Selesai', NULL, '2026-12-26 04:39:46', '2026-12-26 04:40:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 1, 'api-token', '285b5f8a75d61cf42d44652c9149ba5052430bae9e8cc936fcd4f2b5be0bed47', '[\"*\"]', '2026-12-17 23:46:26', NULL, '2026-12-17 23:40:19', '2026-12-17 23:46:26'),
(2, 'App\\Models\\User', 1, 'api-token', '6c5ce50a33ead8ff4f7aa41374ee0a60accb94e5e143ae93e423c2b290c9d875', '[\"*\"]', NULL, NULL, '2026-12-17 23:43:33', '2026-12-17 23:43:33'),
(3, 'App\\Models\\User', 3, 'api-token', '0658a4e34b94ec3e4aca49fae2e2045e75bf1e0402e52c02dfd9c09e9a872c1f', '[\"*\"]', NULL, NULL, '2026-12-18 12:01:00', '2026-12-18 12:01:00'),
(4, 'App\\Models\\User', 3, 'api-token', 'a7d282485129aa3d18dd422aab7c2b6427fc6d523440210684f3f59aebd682f0', '[\"*\"]', '2026-12-18 12:03:02', NULL, '2026-12-18 12:02:17', '2026-12-18 12:03:02'),
(5, 'App\\Models\\User', 4, 'api-token', '063f9d1315cb3bc984ce2207c1bd1a5ac44e85958f943f3e253892152116ccf1', '[\"*\"]', '2026-12-18 12:31:47', NULL, '2026-12-18 12:07:29', '2026-12-18 12:31:47'),
(6, 'App\\Models\\User', 5, 'api-token', 'e7f7f302263976f8055ef6425a061b293842f3c85317a56cabd4ba8d074eb6e6', '[\"*\"]', '2026-12-26 04:21:18', NULL, '2026-12-26 02:45:36', '2026-12-26 04:21:18'),
(7, 'App\\Models\\User', 6, 'api-token', 'faf4b7ba27490adf8e3f5f88c6203d0828a7f135eedccb8941574cadc017018f', '[\"*\"]', '2026-12-26 04:19:47', NULL, '2026-12-26 03:24:23', '2026-12-26 04:19:47'),
(8, 'App\\Models\\User', 6, 'api-token', '65abac0710c8ad3cc222847d46dac0e9a8221d5f943438dafdaadb9abfb198fc', '[\"*\"]', '2026-12-26 04:41:01', NULL, '2026-12-26 04:35:20', '2026-12-26 04:41:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('8biAFUw0BmYPm8o2tnkLusOhVa6n2ZRY7Z2MYGLc', NULL, '127.0.0.1', 'PostmanRuntime/2.21.0', 'eyJfdG9rZW4iOiIyZDJVSHVVVThSMGVXNDBWdmFiaTdOUnV4ckp6d1lZVUR3TGJJVDY0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1798282184),
('b0FNXzKV5GjhyNy84ocpf2vIHKZmPVvsQ9eypuQt', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ4amZOcXlDNlRjZHRtUDAxdlR6V1RuYldGY0tKRG1hTzlGaHhVM1RMIiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoyLCJwYXNzd29yZF9oYXNoX3dlYiI6Ijc0OWJlYjliNWRlZjcxZjRjOTRmNDRiNDA3ZjMzYzA1YWJlNGNkMjAzNjI3OTNjMTA1Y2Q3MjhkMTVhYWI5YjIifQ==', 1797988668);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'petugas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Admin Lab', 'admin@lab.com', NULL, '$2y$12$LaBZ1nQhHj6CZ9omZfJdhuCOr1PwIT98.ooBfdp7O6vH6UqKW3tYK', NULL, '2026-12-11 12:11:49', '2026-12-11 12:11:49', 'admin'),
(2, 'Petugas Lab', 'petugas@lab.com', NULL, '$2y$12$2k1NeHcqxoop2VFeW89Fm.LPaYH6gtMiaIWsznn68Y7uzzsncloqG', NULL, '2026-12-11 12:11:49', '2026-12-11 12:11:49', 'petugas'),
(3, 'Petugas Test', 'petugas@test.com', NULL, '$2y$12$kF.xyXLvkpPA/00u0lroiuZDqi16LB9bfV0/LBsaXv63v5kirV0.K', NULL, '2026-12-18 11:57:24', '2026-12-18 11:57:24', 'petugas'),
(4, 'Mahasiswa Test', 'mhs@test.com', NULL, '$2y$12$qZJ6Pxub.G.6cDPYQRjw9exHculWTRO4DIBT/nqHR/v2ONeyEdruu', NULL, '2026-12-18 12:07:16', '2026-12-18 12:07:16', 'mahasiswa'),
(5, 'Admin', 'admin@example.com', NULL, '$2y$12$9LRHGIeVTKRJIJ7PMnAwAOCaRrhlCbI9t6jhj0WrVHJSOjt/H3Pjm', NULL, '2026-12-26 02:44:38', '2026-12-26 02:44:38', 'petugas'),
(6, 'Mahasiswa Test', 'mahasiswa@test.com', NULL, '$2y$12$5WBJ85WlC10bUBo/7vPVzuBsEVG35ao5PCbWzyPQxUxj9hzC8FsCm', NULL, '2026-12-26 03:21:47', '2026-12-26 03:21:47', 'mahasiswa');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barangs_kode_barang_unique` (`kode_barang`),
  ADD KEY `barangs_kategori_id_foreign` (`kategori_id`),
  ADD KEY `barangs_lokasi_id_foreign` (`lokasi_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategoris`
--
ALTER TABLE `kategoris`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lokasis`
--
ALTER TABLE `lokasis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lokasis_kode_unique` (`kode`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mutasis`
--
ALTER TABLE `mutasis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mutasis_barang_id_foreign` (`barang_id`),
  ADD KEY `mutasis_lokasi_asal_id_foreign` (`lokasi_asal_id`),
  ADD KEY `mutasis_lokasi_tujuan_id_foreign` (`lokasi_tujuan_id`),
  ADD KEY `mutasis_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjaman_barang_id_foreign` (`barang_id`),
  ADD KEY `peminjaman_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `lokasis`
--
ALTER TABLE `lokasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `mutasis`
--
ALTER TABLE `mutasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `barangs`
--
ALTER TABLE `barangs`
  ADD CONSTRAINT `barangs_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `barangs_lokasi_id_foreign` FOREIGN KEY (`lokasi_id`) REFERENCES `lokasis` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `mutasis`
--
ALTER TABLE `mutasis`
  ADD CONSTRAINT `mutasis_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mutasis_lokasi_asal_id_foreign` FOREIGN KEY (`lokasi_asal_id`) REFERENCES `lokasis` (`id`),
  ADD CONSTRAINT `mutasis_lokasi_tujuan_id_foreign` FOREIGN KEY (`lokasi_tujuan_id`) REFERENCES `lokasis` (`id`),
  ADD CONSTRAINT `mutasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
