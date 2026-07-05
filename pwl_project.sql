-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2026 at 02:46 PM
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
-- Database: `pwl_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` VARCHAR(255) NOT NULL,
  `value` MEDIUMTEXT NOT NULL,
  `expiration` INT(11) NOT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` VARCHAR(255) NOT NULL,
  `owner` VARCHAR(255) NOT NULL,
  `expiration` INT(11) NOT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `uuid` VARCHAR(255) NOT NULL,
  `connection` TEXT NOT NULL,
  `queue` TEXT NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `exception` LONGTEXT NOT NULL,
  `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP()
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `queue` VARCHAR(255) NOT NULL,
  `payload` LONGTEXT NOT NULL,
  `attempts` TINYINT(3) UNSIGNED NOT NULL,
  `reserved_at` INT(10) UNSIGNED DEFAULT NULL,
  `available_at` INT(10) UNSIGNED NOT NULL,
  `created_at` INT(10) UNSIGNED NOT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` VARCHAR(255) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `total_jobs` INT(11) NOT NULL,
  `pending_jobs` INT(11) NOT NULL,
  `failed_jobs` INT(11) NOT NULL,
  `failed_job_ids` LONGTEXT NOT NULL,
  `options` MEDIUMTEXT DEFAULT NULL,
  `cancelled_at` INT(11) DEFAULT NULL,
  `created_at` INT(11) NOT NULL,
  `finished_at` INT(11) DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` INT(10) UNSIGNED NOT NULL,
  `migration` VARCHAR(255) NOT NULL,
  `batch` INT(11) NOT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_03_12_104253_create_table_mahasiswa', 1),
(5, '2026_03_12_114253_create_table_dosen', 1),
(6, '2026_03_12_114353_create_table_jurusan', 1),
(7, '2026_03_12_114453_create_table_mata_kuliah', 1),
(8, '2026_05_22_122322_create_table_kelas', 1),
(9, '2026_06_11_172900_create_table_krs', 1),
(10, '2026_06_11_172920_create_table_krs_detail', 1),
(11, '2026_06_13_105038_create_personal_access_tokens_table', 1),
(12, '2026_06_15_055356_add_role_to_users_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `tokenable_type` VARCHAR(255) NOT NULL,
  `tokenable_id` BIGINT(20) UNSIGNED NOT NULL,
  `name` TEXT NOT NULL,
  `token` VARCHAR(64) NOT NULL,
  `abilities` TEXT DEFAULT NULL,
  `last_used_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` VARCHAR(255) NOT NULL,
  `user_id` BIGINT(20) UNSIGNED DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT(11) NOT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('YnXbk1YONr2MdeRYHOF62edCxow4a5sErGXLWTxF', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYVA5ZjIwOGhVeWVrZ1BoZk1JbFRHeG13WTFmMEJhRFJoZmV1UFhpRiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=', 1781613945);

-- --------------------------------------------------------

--
-- Table structure for table `table_dosen`
--

CREATE TABLE `table_dosen` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `Fullname` VARCHAR(255) NOT NULL,
  `NIP` VARCHAR(255) NOT NULL,
  `NIDN` VARCHAR(255) NOT NULL,
  `Pendidikan_Terakhir` VARCHAR(255) NOT NULL,
  `Jurusan_id` VARCHAR(255) NOT NULL,
  `Tempat_Lahir` VARCHAR(255) NOT NULL,
  `Tanggal_Lahir` DATE NOT NULL,
  `Alamat` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `table_jurusan`
--

CREATE TABLE `table_jurusan` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `Kode_Jurusan` VARCHAR(255) NOT NULL,
  `Nama_Jurusan` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `table_kelas`
--

CREATE TABLE `table_kelas` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `kode_kelas` VARCHAR(255) NOT NULL,
  `kode_mata_kuliah` BIGINT(20) UNSIGNED NOT NULL,
  `kode_dosen` BIGINT(20) UNSIGNED NOT NULL,
  `hari` ENUM('senin','selasa','rabu','kamis','jumat') NOT NULL,
  `jam` ENUM('07:00 - 08:40','08:50 - 11:30','12:30 - 14:10','17:00 - 18:40','19:00 - 20:40') NOT NULL,
  `tahun_ajaran` VARCHAR(255) NOT NULL,
  `ruang_kelas` VARCHAR(255) NOT NULL,
  `jumlah_max` INT(11) NOT NULL,
  `jumlah_mahasiswa` INT(11) NOT NULL DEFAULT 0,
  `semester` ENUM('ganjil','genap') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `table_krs`
--

CREATE TABLE `table_krs` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `kode_mahasiswa` BIGINT(20) UNSIGNED NOT NULL,
  `tahun_ajaran` VARCHAR(255) NOT NULL,
  `semester` ENUM('ganjil','genap') NOT NULL,
  `status` ENUM('pending','approved','partial','declined') NOT NULL,
  `total_sks` INT(11) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `table_krs_detail`
--

CREATE TABLE `table_krs_detail` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `krs_id` BIGINT(20) UNSIGNED NOT NULL,
  `kelas_id` BIGINT(20) UNSIGNED NOT NULL,
  `status` ENUM('pending','approved','declined') NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `table_mahasiswa`
--

CREATE TABLE `table_mahasiswa` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `Fullname` VARCHAR(255) NOT NULL,
  `NIM` VARCHAR(255) NOT NULL,
  `NIDN` VARCHAR(255) NOT NULL,
  `Tempat_Lahir` VARCHAR(255) NOT NULL,
  `Tanggal_Lahir` DATE NOT NULL,
  `Alamat` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `table_mata_kuliah`
--

CREATE TABLE `table_mata_kuliah` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `Jurusan_Id` INT(11) NOT NULL,
  `Kode_Mata_Kuliah` VARCHAR(255) NOT NULL,
  `Nama_Mata_Kuliah` VARCHAR(255) NOT NULL,
  `SKS` INT(11) NOT NULL,
  `Dosen_Id` INT(11) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` BIGINT(20) UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) NOT NULL DEFAULT 'mahasiswa',
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', '2026-06-14 02:48:55', '$2y$12$SE842oKhtELE3TRkuZ7KZ.LzMjGmQKWArVeZYvtTYZ4EmEZEb2dhy', 'mahasiswa', 'zTJ0M3GL7A', '2026-06-14 02:48:56', '2026-06-14 02:48:56'),
(2, 'Eric', 'eric@example.com', NULL, '$2y$12$RSTfc1I9p89KoDj4yIPOnOpKXoK2yNP.Q5cU0liXsC3hYleTPwva6', 'dosen', NULL, '2026-06-14 22:57:41', '2026-06-16 05:26:33'),
(3, 'Vanessa', 'vanessa@example.com', NULL, '$2y$12$gyObn5XAQ.6DJM7jvXvjb.WD0hSrLC4RUsidcAOK3GII/XooA2teS', 'mahasiswa', NULL, '2026-06-14 22:57:42', '2026-06-16 05:26:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `table_dosen`
--
ALTER TABLE `table_dosen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `table_dosen_nip_unique` (`NIP`),
  ADD UNIQUE KEY `table_dosen_nidn_unique` (`NIDN`);

--
-- Indexes for table `table_jurusan`
--
ALTER TABLE `table_jurusan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `table_jurusan_kode_jurusan_unique` (`Kode_Jurusan`);

--
-- Indexes for table `table_kelas`
--
ALTER TABLE `table_kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `table_kelas_kode_dosen_hari_jam_tahun_ajaran_semester_unique` (`kode_dosen`,`hari`,`jam`,`tahun_ajaran`,`semester`),
  ADD UNIQUE KEY `table_kelas_ruang_kelas_hari_jam_tahun_ajaran_semester_unique` (`ruang_kelas`,`hari`,`jam`,`tahun_ajaran`,`semester`),
  ADD KEY `table_kelas_kode_mata_kuliah_foreign` (`kode_mata_kuliah`);

--
-- Indexes for table `table_krs`
--
ALTER TABLE `table_krs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `table_krs_kode_mahasiswa_foreign` (`kode_mahasiswa`);

--
-- Indexes for table `table_krs_detail`
--
ALTER TABLE `table_krs_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `table_krs_detail_krs_id_foreign` (`krs_id`),
  ADD KEY `table_krs_detail_kelas_id_foreign` (`kelas_id`);

--
-- Indexes for table `table_mahasiswa`
--
ALTER TABLE `table_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `table_mahasiswa_nim_unique` (`NIM`),
  ADD UNIQUE KEY `table_mahasiswa_nidn_unique` (`NIDN`);

--
-- Indexes for table `table_mata_kuliah`
--
ALTER TABLE `table_mata_kuliah`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `table_mata_kuliah_kode_mata_kuliah_unique` (`Kode_Mata_Kuliah`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_dosen`
--
ALTER TABLE `table_dosen`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_jurusan`
--
ALTER TABLE `table_jurusan`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_kelas`
--
ALTER TABLE `table_kelas`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_krs`
--
ALTER TABLE `table_krs`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_krs_detail`
--
ALTER TABLE `table_krs_detail`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_mahasiswa`
--
ALTER TABLE `table_mahasiswa`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_mata_kuliah`
--
ALTER TABLE `table_mata_kuliah`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `table_kelas`
--
ALTER TABLE `table_kelas`
  ADD CONSTRAINT `table_kelas_kode_dosen_foreign` FOREIGN KEY (`kode_dosen`) REFERENCES `table_dosen` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `table_kelas_kode_mata_kuliah_foreign` FOREIGN KEY (`kode_mata_kuliah`) REFERENCES `table_mata_kuliah` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `table_krs`
--
ALTER TABLE `table_krs`
  ADD CONSTRAINT `table_krs_kode_mahasiswa_foreign` FOREIGN KEY (`kode_mahasiswa`) REFERENCES `table_mahasiswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `table_krs_detail`
--
ALTER TABLE `table_krs_detail`
  ADD CONSTRAINT `table_krs_detail_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `table_kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `table_krs_detail_krs_id_foreign` FOREIGN KEY (`krs_id`) REFERENCES `table_krs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

