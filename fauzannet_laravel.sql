-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2026 at 01:55 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fauzannet_laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `aturan_pembatalan`
--

CREATE TABLE `aturan_pembatalan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `min_jam_sebelum` int(10) UNSIGNED NOT NULL,
  `persen_potongan` decimal(5,2) NOT NULL DEFAULT 0.00,
  `boleh_refund` tinyint(1) NOT NULL DEFAULT 1,
  `boleh_pindah_jadwal` tinyint(1) NOT NULL DEFAULT 1,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aturan_pembatalan`
--

INSERT INTO `aturan_pembatalan` (`id`, `min_jam_sebelum`, `persen_potongan`, `boleh_refund`, `boleh_pindah_jadwal`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 24, 10.00, 1, 1, 'Batal minimal 24 jam sebelum jadwal: potongan 10%', '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(2, 6, 50.00, 1, 1, 'Batal 6-24 jam sebelum jadwal: potongan 50%', '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(3, 0, 100.00, 0, 1, 'Batal kurang dari 6 jam sebelum jadwal: tidak ada refund, hanya pindah jadwal', '2026-12-15 05:22:11', '2026-12-15 05:22:11');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_booking` varchar(30) NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `kategori_layanan_id` bigint(20) UNSIGNED NOT NULL,
  `pc_id` bigint(20) UNSIGNED NOT NULL,
  `mulai_at` datetime NOT NULL,
  `selesai_at` datetime NOT NULL,
  `durasi_jam` tinyint(3) UNSIGNED NOT NULL,
  `total_bayar` int(10) UNSIGNED NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'menunggu_pembayaran',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `kode_booking`, `pelanggan_id`, `kategori_layanan_id`, `pc_id`, `mulai_at`, `selesai_at`, `durasi_jam`, `total_bayar`, `status`, `created_at`, `updated_at`) VALUES
(1, 'FZN-261215-1896', 1, 4, 6, '2026-12-16 20:00:00', '2026-12-16 22:00:00', 2, 12000, 'aktif', '2026-12-15 05:23:27', '2026-12-15 05:24:13'),
(2, 'FZN-261215-2325', 2, 4, 7, '2026-12-16 21:00:00', '2026-12-16 23:00:00', 2, 12000, 'aktif', '2026-12-15 05:40:12', '2026-12-17 00:34:31'),
(3, 'FZN-261215-2396', 3, 4, 7, '2026-12-16 12:00:00', '2026-12-16 14:00:00', 2, 12000, 'dibatalkan', '2026-12-15 06:11:43', '2026-12-16 23:47:35'),
(4, 'FZN-261224-7606', 4, 4, 7, '2026-12-25 20:00:00', '2026-12-25 22:00:00', 2, 12000, 'dibatalkan', '2026-12-23 20:35:18', '2026-12-23 20:45:32'),
(5, 'FZN-261224-5085', 5, 1, 3, '2026-12-24 14:00:00', '2026-12-24 16:00:00', 2, 400000, 'pindah_jadwal', '2026-12-23 20:54:31', '2026-12-23 20:59:46'),
(6, 'FZN-261229-4563', 6, 5, 7, '2026-12-30 22:00:00', '2026-12-30 23:00:00', 1, 0, 'dibatalkan', '2026-12-29 04:59:26', '2026-12-29 05:00:00'),
(7, 'FZN-261229-0208', 6, 5, 7, '2026-12-30 19:00:00', '2026-12-30 20:00:00', 1, 6000, 'dibatalkan', '2026-12-29 05:12:19', '2026-12-29 05:24:17');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_layanan`
--

CREATE TABLE `kategori_layanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tipe` varchar(20) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tarif_per_jam` int(10) UNSIGNED NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_layanan`
--

INSERT INTO `kategori_layanan` (`id`, `slug`, `nama`, `tipe`, `deskripsi`, `tarif_per_jam`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'kemenkes', 'Pemilihan Internship Kemenkes', 'Prioritas', 'Kecepatan internet 300Mbps 1:1. Seluruh pelanggan reguler tidak diperkenankan bermain saat jam reservasi ini (Privat).', 200000, 1, '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(2, 'imigrasi', 'Keimigrasian', 'Prioritas', 'Kecepatan internet 300Mbps 1:1. Seluruh pelanggan reguler tidak diperkenankan bermain saat jam reservasi ini (Privat).', 150000, 1, '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(3, 'warticket', 'War Ticket', 'Prioritas', 'Kecepatan internet 300Mbps 1:1. Seluruh pelanggan reguler tidak diperkenankan bermain saat jam reservasi ini (Privat).', 75000, 1, '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(4, 'tamu', 'Beli Paket (Tamu)', 'Reguler', 'Voucher otomatis setelah pembayaran sukses, login mandiri di PC booking.', 6000, 1, '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(5, 'booking-member', 'Booking Member', 'Member', 'Amankan 1 PC untuk self-check-in. Durasi main mengikuti saldo aktual saat login.', 6000, 1, '2026-12-29 04:50:09', '2026-12-29 04:50:09');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2026_12_14_000002_create_pelanggan_table', 1),
(2, '2026_12_14_000003_create_kategori_layanan_table', 1),
(3, '2026_12_14_000004_create_pc_table', 1),
(4, '2026_12_14_000006_create_booking_table', 1),
(5, '2026_12_14_000007_create_pembayaran_table', 1),
(6, '2026_12_14_000008_create_voucher_table', 1),
(7, '2026_12_15_000001_add_midtrans_to_pembayaran_table', 1),
(8, '2026_12_15_000002_create_aturan_pembatalan_table', 1),
(9, '2026_12_15_000003_create_pengajuan_pembatalan_table', 1),
(10, '2026_12_15_000004_create_refund_table', 1),
(11, '2026_12_15_000005_add_password_to_voucher_table', 1),
(12, '2026_12_15_000006_create_users_table', 2),
(13, '2026_12_27_000007_add_member_to_pelanggan_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `pc`
--

CREATE TABLE `pc` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_pc` varchar(20) NOT NULL,
  `zona` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pc`
--

INSERT INTO `pc` (`id`, `kode_pc`, `zona`, `status`, `created_at`, `updated_at`) VALUES
(1, 'PC-01', 'VIP 300Mbps', 'tersedia', '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(2, 'PC-02', 'VIP 300Mbps', 'tersedia', '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(3, 'PC-03', 'VIP 300Mbps', 'tersedia', '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(4, 'PC-04', 'VIP 300Mbps', 'tersedia', '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(5, 'PC-05', 'Reguler Arena', 'offline', '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(6, 'PC-06', 'Reguler Arena', 'tersedia', '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(7, 'PC-07', 'Reguler Arena', 'tersedia', '2026-12-15 05:22:11', '2026-12-15 05:22:11'),
(8, 'PC-08', 'Reguler Arena', 'tersedia', '2026-12-15 05:22:11', '2026-12-15 05:22:11');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_member` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `saldo` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `no_hp`, `email`, `created_at`, `updated_at`, `id_member`, `password`, `saldo`) VALUES
(1, 'langit', '084325432543', 'langit@gmail.com', '2026-12-15 05:23:27', '2026-12-15 05:23:27', NULL, NULL, 0),
(2, 'rangga', '08432742423', 'rangga@gmail.com', '2026-12-15 05:40:12', '2026-12-15 05:40:12', NULL, NULL, 0),
(3, 'bayu', '08312643728', 'bayu@gmail.com', '2026-12-15 06:11:43', '2026-12-15 06:11:43', NULL, NULL, 0),
(4, 'silvy', '084372647212', 'silvy@gmail.com', '2026-12-23 20:35:18', '2026-12-23 20:35:18', NULL, NULL, 0),
(5, 'rara', '0821123456789', 'rara@gmail.com', '2026-12-23 20:54:31', '2026-12-23 20:54:31', NULL, NULL, 0),
(6, 'Rani Member', '081200000001', 'rani@contoh.id', '2026-12-29 04:50:09', '2026-12-29 05:24:17', 'MBR-0001', '$2y$12$/G0hS/6J8HBpbIcS02lfK.50MtCsTwG8LMF979jff4PD.16JOfoG6', 49400),
(7, 'Dimas Member', '081200000002', 'dimas@contoh.id', '2026-12-29 04:50:10', '2026-12-29 04:50:10', 'MBR-0002', '$2y$12$PzHNEgZP0qfh0Rt6KuHMx.xx9ww3W4zqExWF7hrZvqzj9YRKAAOz6', 3000);

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` varchar(50) DEFAULT NULL,
  `metode` varchar(50) NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'menunggu',
  `referensi` varchar(100) DEFAULT NULL,
  `snap_token` text DEFAULT NULL,
  `dibayar_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `booking_id`, `order_id`, `metode`, `jumlah`, `status`, `referensi`, `snap_token`, `dibayar_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'FZN-261215-1896', 'qris', 12000, 'berhasil', 'e31146dc-239c-4207-b6fc-0418c045ae34', '294502cb-dbb8-45b0-bcc7-46e050214d35', '2026-12-15 12:24:13', '2026-12-15 05:23:27', '2026-12-15 05:24:13'),
(2, 2, 'FZN-261215-2325', 'qris', 12000, 'berhasil', 'd9bbaf2b-e238-4ff2-910d-84d84970002b', 'd939e186-9f0e-4407-bb43-42edacd61a94', '2026-12-16 05:12:14', '2026-12-15 05:40:12', '2026-12-15 22:12:14'),
(3, 3, 'FZN-261215-2396', 'qris', 12000, 'berhasil', 'c459a172-f2c9-45ab-8d9c-3b856defbc3f', '6482574d-d430-4a79-a310-74fbe3023075', '2026-12-15 13:14:06', '2026-12-15 06:11:43', '2026-12-15 06:14:06'),
(4, 4, 'FZN-261224-7606', 'qris', 12000, 'berhasil', '23b9face-6bfe-466a-b0ce-76612371f508', '5b362212-3aaa-4d77-87fb-17d703ea60ac', '2026-12-24 03:40:46', '2026-12-23 20:35:18', '2026-12-23 20:40:46'),
(5, 5, 'FZN-261224-5085', 'echannel', 400000, 'berhasil', '107f4db4-ff28-422c-9b9d-8cbed1d948f9', 'cf85927c-6694-49db-96e6-0f7557d2bef1', '2026-12-24 03:56:58', '2026-12-23 20:54:31', '2026-12-23 20:56:58'),
(6, 7, 'FZN-261229-0208', 'Saldo Member', 6000, 'berhasil', NULL, NULL, '2026-12-29 12:12:19', '2026-12-29 05:12:19', '2026-12-29 05:12:19');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_pembatalan`
--

CREATE TABLE `pengajuan_pembatalan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `alasan` varchar(255) NOT NULL,
  `jenis` varchar(20) NOT NULL,
  `nama_bank` varchar(50) DEFAULT NULL,
  `no_rekening` varchar(30) DEFAULT NULL,
  `atas_nama` varchar(100) DEFAULT NULL,
  `mulai_baru_at` datetime DEFAULT NULL,
  `selesai_baru_at` datetime DEFAULT NULL,
  `pc_baru_id` bigint(20) UNSIGNED DEFAULT NULL,
  `persen_potongan` decimal(5,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'menunggu',
  `alasan_penolakan` varchar(255) DEFAULT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `diproses_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tujuan_refund` varchar(10) NOT NULL DEFAULT 'rekening'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengajuan_pembatalan`
--

INSERT INTO `pengajuan_pembatalan` (`id`, `booking_id`, `alasan`, `jenis`, `nama_bank`, `no_rekening`, `atas_nama`, `mulai_baru_at`, `selesai_baru_at`, `pc_baru_id`, `persen_potongan`, `status`, `alasan_penolakan`, `admin_id`, `diproses_at`, `created_at`, `updated_at`, `tujuan_refund`) VALUES
(1, 3, 'ada urusan mendadak', 'refund', 'shopeepay', '081384445295', 'bayu', NULL, NULL, NULL, 50.00, 'disetujui', NULL, 1, '2026-12-17 06:47:35', '2026-12-15 21:59:39', '2026-12-16 23:47:35', 'rekening'),
(2, 2, 'urusan mendadak', 'pindah_jadwal', NULL, NULL, NULL, '2026-12-16 23:00:00', '2026-12-17 01:00:00', 7, 50.00, 'ditolak', 'jadwal sudah terlewat', 1, '2026-12-17 07:34:31', '2026-12-15 22:19:47', '2026-12-17 00:34:31', 'rekening'),
(3, 4, 'berhalangan', 'refund', 'bca', '425365321', 'silvy', NULL, NULL, NULL, 10.00, 'disetujui', NULL, 1, '2026-12-24 03:45:32', '2026-12-23 20:44:10', '2026-12-23 20:45:32', 'rekening'),
(4, 5, 'nganter mama ke pasar', 'pindah_jadwal', NULL, NULL, NULL, '2026-12-24 14:00:00', '2026-12-24 16:00:00', 3, 50.00, 'disetujui', NULL, 1, '2026-12-24 03:59:46', '2026-12-23 20:58:37', '2026-12-23 20:59:46', 'rekening'),
(5, 7, 'berhalangan dateng', 'refund', NULL, NULL, NULL, NULL, NULL, NULL, 10.00, 'disetujui', NULL, 1, '2026-12-29 12:24:17', '2026-12-29 05:23:42', '2026-12-29 05:24:17', 'saldo');

-- --------------------------------------------------------

--
-- Table structure for table `refund`
--

CREATE TABLE `refund` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengajuan_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah_dibayar` int(10) UNSIGNED NOT NULL,
  `potongan` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `jumlah_refund` int(10) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'diproses',
  `dikembalikan_at` datetime DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `refund`
--

INSERT INTO `refund` (`id`, `pengajuan_id`, `jumlah_dibayar`, `potongan`, `jumlah_refund`, `status`, `dikembalikan_at`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 12000, 6000, 6000, 'selesai', '2026-12-17 06:48:44', NULL, '2026-12-16 23:47:35', '2026-12-16 23:48:44'),
(2, 3, 12000, 1200, 10800, 'selesai', '2026-12-24 03:46:21', NULL, '2026-12-23 20:45:32', '2026-12-23 20:46:21'),
(3, 5, 6000, 600, 5400, 'selesai', '2026-12-29 12:24:17', 'Dikembalikan ke saldo member', '2026-12-29 05:24:17', '2026-12-29 05:24:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'admin',
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `aktif`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Fauzan Net', 'admin', 'admin@fauzannet.test', '$2y$12$GqKxJeXdkl/ozU0Dc3T8cO9cwRmDo/UJZE3bqIkPEPsH3qaanh/NC', 'admin', 1, NULL, '2026-12-16 03:01:53', '2026-12-16 03:01:53'),
(2, 'Owner Fauzan Net', 'owner', 'owner@fauzannet.test', '$2y$12$q1h5JNHMYQXuo3roLuZpEOTbZqkkMKQ.mR2lHMaZoslOaw87m5BiO', 'owner', 1, NULL, '2026-12-16 03:01:53', '2026-12-16 03:01:53');

-- --------------------------------------------------------

--
-- Table structure for table `voucher`
--

CREATE TABLE `voucher` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `password` varchar(20) NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(30) NOT NULL,
  `berlaku_mulai` datetime NOT NULL,
  `berlaku_sampai` datetime NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `voucher`
--

INSERT INTO `voucher` (`id`, `password`, `booking_id`, `kode`, `berlaku_mulai`, `berlaku_sampai`, `status`, `created_at`, `updated_at`) VALUES
(1, '6813', 1, 'VCR-FZN-7979', '2026-12-16 20:00:00', '2026-12-16 22:00:00', 'aktif', '2026-12-15 05:24:13', '2026-12-15 06:08:35'),
(2, '8501', 3, 'VCR-FZN-8434', '2026-12-16 12:00:00', '2026-12-16 14:00:00', 'nonaktif', '2026-12-15 06:14:06', '2026-12-15 21:59:39'),
(3, '5677', 2, 'VCR-FZN-4322', '2026-12-16 21:00:00', '2026-12-16 23:00:00', 'aktif', '2026-12-15 22:12:14', '2026-12-17 00:34:31'),
(4, '8840', 4, 'VCR-FZN-9542', '2026-12-25 20:00:00', '2026-12-25 22:00:00', 'nonaktif', '2026-12-23 20:40:46', '2026-12-23 20:44:10'),
(5, '5676', 5, 'VCR-FZN-1123', '2026-12-24 23:00:00', '2026-12-25 01:00:00', 'nonaktif', '2026-12-23 20:56:58', '2026-12-23 20:58:37'),
(6, '8005', 5, 'VCR-FZN-7544', '2026-12-24 14:00:00', '2026-12-24 16:00:00', 'aktif', '2026-12-23 20:59:46', '2026-12-23 20:59:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aturan_pembatalan`
--
ALTER TABLE `aturan_pembatalan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_kode_booking_unique` (`kode_booking`),
  ADD KEY `booking_pelanggan_id_foreign` (`pelanggan_id`),
  ADD KEY `booking_kategori_layanan_id_foreign` (`kategori_layanan_id`),
  ADD KEY `booking_pc_id_mulai_at_selesai_at_index` (`pc_id`,`mulai_at`,`selesai_at`),
  ADD KEY `booking_status_index` (`status`);

--
-- Indexes for table `kategori_layanan`
--
ALTER TABLE `kategori_layanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategori_layanan_slug_unique` (`slug`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pc`
--
ALTER TABLE `pc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pc_kode_pc_unique` (`kode_pc`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pelanggan_id_member_unique` (`id_member`),
  ADD KEY `pelanggan_no_hp_index` (`no_hp`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembayaran_booking_id_foreign` (`booking_id`);

--
-- Indexes for table `pengajuan_pembatalan`
--
ALTER TABLE `pengajuan_pembatalan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuan_pembatalan_booking_id_foreign` (`booking_id`),
  ADD KEY `pengajuan_pembatalan_pc_baru_id_foreign` (`pc_baru_id`),
  ADD KEY `pengajuan_pembatalan_status_index` (`status`);

--
-- Indexes for table `refund`
--
ALTER TABLE `refund`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `refund_pengajuan_id_unique` (`pengajuan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `voucher`
--
ALTER TABLE `voucher`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `voucher_kode_unique` (`kode`),
  ADD KEY `voucher_booking_id_foreign` (`booking_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aturan_pembatalan`
--
ALTER TABLE `aturan_pembatalan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kategori_layanan`
--
ALTER TABLE `kategori_layanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pc`
--
ALTER TABLE `pc`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `pengajuan_pembatalan`
--
ALTER TABLE `pengajuan_pembatalan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `refund`
--
ALTER TABLE `refund`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `voucher`
--
ALTER TABLE `voucher`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_kategori_layanan_id_foreign` FOREIGN KEY (`kategori_layanan_id`) REFERENCES `kategori_layanan` (`id`),
  ADD CONSTRAINT `booking_pc_id_foreign` FOREIGN KEY (`pc_id`) REFERENCES `pc` (`id`),
  ADD CONSTRAINT `booking_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`);

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengajuan_pembatalan`
--
ALTER TABLE `pengajuan_pembatalan`
  ADD CONSTRAINT `pengajuan_pembatalan_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`),
  ADD CONSTRAINT `pengajuan_pembatalan_pc_baru_id_foreign` FOREIGN KEY (`pc_baru_id`) REFERENCES `pc` (`id`);

--
-- Constraints for table `refund`
--
ALTER TABLE `refund`
  ADD CONSTRAINT `refund_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan_pembatalan` (`id`);

--
-- Constraints for table `voucher`
--
ALTER TABLE `voucher`
  ADD CONSTRAINT `voucher_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
