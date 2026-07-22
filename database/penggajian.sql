-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Jul 2026 pada 08.19
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `penggajian`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_gaji`
--

CREATE TABLE `detail_gaji` (
  `no` bigint(20) UNSIGNED NOT NULL,
  `no_ref` bigint(20) UNSIGNED NOT NULL,
  `nominal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `detail_gaji`
--

INSERT INTO `detail_gaji` (`no`, `no_ref`, `nominal`) VALUES
(2, 1, 250000),
(3, 1, 500000),
(1, 1, 1000000),
(4, 1, 150000),
(5, 1, 500000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `kode_karyawan` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `no_telp` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_rekening` int(11) NOT NULL,
  `rek_bank` int(11) NOT NULL,
  `perusahaan_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`kode_karyawan`, `nama`, `alamat`, `jabatan`, `no_telp`, `email`, `no_rekening`, `rek_bank`, `perusahaan_id`) VALUES
(1, 'Adam Warlock', 'Jalan Raya Depok', 'Manajer', '0894242131', 'adam@gmail.com', 673131, 131313, 4),
(2, 'Anissa Purnama', 'Jalan Limo Raya', 'Sekertaris', '085353111', 'aniss@gmail.com', 4542131, 1233131, 2),
(3, 'Mathew Tetew', 'Jalan Sawangan', 'IT Support', '0893532131', 'mathew@gmail.com', 3213123, 1313131, 5),
(4, 'Muhammad Taufik', 'Jalan Cinere', 'Karyawan', '0853754241', 'tufik@gmail.com', 67313111, 13131311, 1),
(5, 'Lola Liana', 'Jalan Limo Raya', 'Bendahara', '08935364631', 'lianan@gmail.com', 31313111, 1111222, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `keterangan_gaji`
--

CREATE TABLE `keterangan_gaji` (
  `no` bigint(20) UNSIGNED NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `debitkredit` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `keterangan_gaji`
--

INSERT INTO `keterangan_gaji` (`no`, `keterangan`, `debitkredit`) VALUES
(1, 'Gaji Pokok', 'Kredit'),
(2, 'Potongan BPJS Ketenagan Kerja', 'Debit'),
(3, 'Potongan BPJS Kesehatan', 'Debit'),
(4, 'Bonus', 'Kredit'),
(5, 'Hutang', 'Debit');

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
(2, '2026_07_21_133743_create_perusahaans_table', 1),
(3, '2026_07_21_135027_create_karyawans_table', 1),
(4, '2026_07_21_135121_create_keterangan_gajis_table', 1),
(5, '2026_07_21_135141_create_slip_gajis_table', 1),
(6, '2026_07_21_135211_create_detail_gajis_table', 1);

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
-- Struktur dari tabel `perusahaan`
--

CREATE TABLE `perusahaan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `perusahaan`
--

INSERT INTO `perusahaan` (`id`, `nama`, `alamat`, `no_telp`, `email`) VALUES
(1, 'PT Makmur Jaya', 'Jalan Sudirman', '0864762174', 'makmur@gmail.com'),
(2, 'PT Santoso Jaya', 'Jalan Soekarno', '089662211', 'santoso@gmail.com'),
(3, 'PT Harapan Jaya', 'Jalan Soekarno', '08952321231', 'harapanjaya@gmail.com'),
(4, 'PT Elektrik PLN', 'Jalan Habibie', '089535123', 'elektrikpln@gmail.com'),
(5, 'PT Solusi Abadi', 'Jalan Sudirman Said', '0897424141', 'solusiabadi@gmail.com');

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
('khhSYeDf111lD28l66pM8Vfx9tJUiLnna6pgfjpG', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiM1dXNVF4YkQzSlZvcTIxUFprWGpEbFI2M0JRdW1aWWFqM3JIOHlOOSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kZXRhaWxfZ2FqaSI7czo1OiJyb3V0ZSI7czoxNzoiZGV0YWlsX2dhamkuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1784700809);

-- --------------------------------------------------------

--
-- Struktur dari tabel `slip_gaji`
--

CREATE TABLE `slip_gaji` (
  `no_ref` bigint(20) UNSIGNED NOT NULL,
  `tgl` date NOT NULL,
  `total_gaji` int(11) NOT NULL,
  `karyawan_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `slip_gaji`
--

INSERT INTO `slip_gaji` (`no_ref`, `tgl`, `total_gaji`, `karyawan_id`) VALUES
(1, '2025-07-10', 1000000, 1),
(2, '2025-07-08', 500000, 2),
(3, '2025-07-10', 1500000, 3),
(4, '2025-07-10', 700000, 4),
(5, '2025-07-05', 1000000, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Mahendra Alfarel', 'admin', 'farel@gmail.com', '2026-07-21 22:26:54', '$2y$12$6yQwSqv2b/I389PJKSwHRuJVOKQqTxg2z.NSLi2TiYmiNKoOTr7oy', 'EdZNzS1qUjm10G9KTZj8neccxUPCanz5ub1a6wQqqCWnnYPNPzw11MOcYojQ', '2026-07-21 22:26:54', '2026-07-21 22:26:54');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_gaji`
--
ALTER TABLE `detail_gaji`
  ADD KEY `keterangan_gaji_id` (`no`),
  ADD KEY `slip_gaji_id` (`no_ref`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`kode_karyawan`),
  ADD UNIQUE KEY `karyawan_email_unique` (`email`),
  ADD KEY `id_perusahaan` (`perusahaan_id`);

--
-- Indeks untuk tabel `keterangan_gaji`
--
ALTER TABLE `keterangan_gaji`
  ADD PRIMARY KEY (`no`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `perusahaan`
--
ALTER TABLE `perusahaan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `perusahaan_email_unique` (`email`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `slip_gaji`
--
ALTER TABLE `slip_gaji`
  ADD PRIMARY KEY (`no_ref`),
  ADD KEY `id_karyawan` (`karyawan_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `kode_karyawan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `keterangan_gaji`
--
ALTER TABLE `keterangan_gaji`
  MODIFY `no` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `perusahaan`
--
ALTER TABLE `perusahaan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `slip_gaji`
--
ALTER TABLE `slip_gaji`
  MODIFY `no_ref` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_gaji`
--
ALTER TABLE `detail_gaji`
  ADD CONSTRAINT `keterangan_gaji_id` FOREIGN KEY (`no`) REFERENCES `keterangan_gaji` (`no`),
  ADD CONSTRAINT `slip_gaji_id` FOREIGN KEY (`no_ref`) REFERENCES `slip_gaji` (`no_ref`);

--
-- Ketidakleluasaan untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `id_perusahaan` FOREIGN KEY (`perusahaan_id`) REFERENCES `perusahaan` (`id`);

--
-- Ketidakleluasaan untuk tabel `slip_gaji`
--
ALTER TABLE `slip_gaji`
  ADD CONSTRAINT `id_karyawan` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`kode_karyawan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
