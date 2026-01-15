-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 15, 2026 at 11:35 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `manajemen_sekolah`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id` int NOT NULL,
  `siswa_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `sesi` int NOT NULL,
  `status` enum('hadir','sakit','izin','alfa','terlambat','dinas','cuti') DEFAULT 'alfa',
  `keterangan` text,
  `waktu_absen` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `guru_id` int DEFAULT NULL,
  `metode_absen` enum('manual','qr_code','fingerprint','face_recognition') DEFAULT 'manual',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `bukti_izin` varchar(255) DEFAULT NULL,
  `verified_by` int DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `activity` varchar(255) NOT NULL,
  `module` varchar(50) DEFAULT NULL,
  `action` varchar(50) DEFAULT NULL,
  `details` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `referrer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `aktivitas_siswa`
--

CREATE TABLE `aktivitas_siswa` (
  `id` int NOT NULL,
  `siswa_id` int NOT NULL,
  `jenis_aktivitas` enum('absensi','prestasi','pelanggaran','perubahan_data','lainnya') NOT NULL,
  `deskripsi` text NOT NULL,
  `tanggal` date NOT NULL,
  `waktu` time NOT NULL,
  `created_by` int DEFAULT NULL,
  `referensi_id` int DEFAULT NULL,
  `referensi_tabel` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_kelas`
--

CREATE TABLE `jadwal_kelas` (
  `id` int NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') NOT NULL,
  `sesi` int NOT NULL,
  `mapel_id` int DEFAULT NULL,
  `kelas_id` int DEFAULT NULL,
  `guru_id` int DEFAULT NULL,
  `ruangan` varchar(20) DEFAULT NULL,
  `tahun_ajaran` varchar(9) DEFAULT NULL,
  `semester` enum('ganjil','genap') DEFAULT 'ganjil',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jadwal_kelas`
--

INSERT INTO `jadwal_kelas` (`id`, `hari`, `sesi`, `mapel_id`, `kelas_id`, `guru_id`, `ruangan`, `tahun_ajaran`, `semester`, `status`, `created_at`, `updated_at`) VALUES
(9, 'Senin', 1, 17, 8, 5, '1', '2022/2026', 'ganjil', 'aktif', '2026-01-13 09:05:50', '2026-01-13 09:05:57'),
(10, 'Senin', 2, 18, 8, 6, '1', '2022/2026', 'ganjil', 'aktif', '2026-01-13 09:06:38', '2026-01-13 09:07:04');

-- --------------------------------------------------------

--
-- Table structure for table `jam_pelajaran`
--

CREATE TABLE `jam_pelajaran` (
  `id` int NOT NULL,
  `sesi` int NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `keterangan` varchar(50) DEFAULT NULL,
  `jenis` enum('normal','istirahat','upacara','khusus') DEFAULT 'normal',
  `hari` enum('senin','selasa','rabu','kamis','jumat','sabtu','minggu','semua') DEFAULT 'semua',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jam_pelajaran`
--

INSERT INTO `jam_pelajaran` (`id`, `sesi`, `jam_mulai`, `jam_selesai`, `keterangan`, `jenis`, `hari`, `status`, `created_at`, `updated_at`) VALUES
(3, 1, '07:30:00', '09:15:00', 'IPA', 'normal', 'semua', 'aktif', '2026-01-13 08:32:00', '2026-01-13 08:32:00'),
(4, 2, '09:25:00', '10:30:00', 'MATEMATIKA', 'normal', 'semua', 'aktif', '2026-01-13 08:32:19', '2026-01-13 08:32:19');

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` int NOT NULL,
  `kode_kelas` varchar(10) NOT NULL,
  `nama_kelas` varchar(50) NOT NULL,
  `tingkat` enum('X','XI','XII') NOT NULL,
  `jurusan` varchar(50) DEFAULT NULL,
  `wali_kelas_id` int DEFAULT NULL,
  `kapasitas` int DEFAULT '30',
  `ruangan` varchar(20) DEFAULT NULL,
  `tahun_ajaran` varchar(9) DEFAULT NULL,
  `semester` enum('ganjil','genap') DEFAULT 'ganjil',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `kode_kelas`, `nama_kelas`, `tingkat`, `jurusan`, `wali_kelas_id`, `kapasitas`, `ruangan`, `tahun_ajaran`, `semester`, `status`, `created_at`, `updated_at`) VALUES
(8, 'X', 'X MIPA 1', 'X', 'MIPA', 5, 30, '1', '2022/2026', 'ganjil', 'aktif', '2026-01-13 08:30:21', '2026-01-13 08:30:21'),
(9, 'XI ', 'XI MIPA 1', 'XI', 'MIPA', 6, 30, '2', '2022/2026', 'ganjil', 'aktif', '2026-01-13 08:30:44', '2026-01-13 08:30:44'),
(10, 'XII', 'XII MIPA 1', 'XII', 'MIPA', 7, 30, '3', '2022/2026', 'ganjil', 'aktif', '2026-01-13 08:31:02', '2026-01-13 08:31:02');

-- --------------------------------------------------------

--
-- Table structure for table `mata_pelajaran`
--

CREATE TABLE `mata_pelajaran` (
  `id` int NOT NULL,
  `kode_mapel` varchar(10) NOT NULL,
  `nama_mapel` varchar(100) NOT NULL,
  `kategori` enum('umum','jurusan','peminatan','ekstrakurikuler') DEFAULT 'umum',
  `tingkat` enum('X','XI','XII','semua') DEFAULT 'semua',
  `jurusan` varchar(50) DEFAULT NULL,
  `guru_id` int DEFAULT NULL,
  `kelas_id` int DEFAULT NULL,
  `semester` enum('ganjil','genap','tahunan') DEFAULT 'tahunan',
  `tahun_ajaran` varchar(9) DEFAULT NULL,
  `jam_per_minggu` int DEFAULT '2',
  `deskripsi` text,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mata_pelajaran`
--

INSERT INTO `mata_pelajaran` (`id`, `kode_mapel`, `nama_mapel`, `kategori`, `tingkat`, `jurusan`, `guru_id`, `kelas_id`, `semester`, `tahun_ajaran`, `jam_per_minggu`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(17, 'BI01', 'BAHASA INDONESIA', 'umum', 'semua', NULL, NULL, NULL, 'tahunan', NULL, 2, NULL, 'aktif', '2026-01-13 08:31:10', '2026-01-13 08:31:10'),
(18, 'BI02', 'MATEMATIKA', 'umum', 'semua', NULL, NULL, NULL, 'tahunan', NULL, 2, NULL, 'aktif', '2026-01-13 08:31:16', '2026-01-13 08:31:16'),
(19, 'BI03', 'IPS', 'umum', 'semua', NULL, NULL, NULL, 'tahunan', NULL, 2, NULL, 'aktif', '2026-01-13 08:31:24', '2026-01-13 08:31:24');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','warning','success','danger') DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT '0',
  `link` varchar(255) DEFAULT NULL,
  `data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `poin_kategori`
--

CREATE TABLE `poin_kategori` (
  `id` int NOT NULL,
  `jenis` enum('prestasi','pelanggaran') NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text,
  `poin_min` int DEFAULT '0',
  `poin_max` int DEFAULT '0',
  `sanksi` text,
  `penghargaan` text,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `poin_pelanggaran`
--

CREATE TABLE `poin_pelanggaran` (
  `id` int NOT NULL,
  `siswa_id` int NOT NULL,
  `jenis_pelanggaran` enum('ringan','sedang','berat') NOT NULL,
  `kategori_pelanggaran` varchar(100) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `poin` int NOT NULL,
  `tanggal` date NOT NULL,
  `sanksi` text,
  `lokasi` varchar(100) DEFAULT NULL,
  `saksi` varchar(100) DEFAULT NULL,
  `ditindak_oleh` int DEFAULT NULL,
  `status` enum('pending','ditindak','selesai') DEFAULT 'pending',
  `tindak_lanjut` text,
  `follow_up_by` int DEFAULT NULL,
  `follow_up_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `poin_prestasi`
--

CREATE TABLE `poin_prestasi` (
  `id` int NOT NULL,
  `siswa_id` int NOT NULL,
  `jenis_prestasi` enum('akademik','non-akademik','sosial','olahraga','seni','lainnya') DEFAULT 'akademik',
  `kategori` enum('prestasi','penghargaan','lomba','kejuaraan') DEFAULT 'prestasi',
  `nama_prestasi` varchar(200) NOT NULL,
  `deskripsi` text,
  `tingkat` enum('sekolah','kecamatan','kabupaten','provinsi','nasional','internasional') NOT NULL,
  `peringkat` enum('juara_1','juara_2','juara_3','harapan','partisipasi') DEFAULT 'partisipasi',
  `poin` int NOT NULL,
  `tanggal` date NOT NULL,
  `penyelenggara` varchar(100) DEFAULT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `keterangan` text,
  `dokumen` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `approved_by` int DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `poin_siswa`
--

CREATE TABLE `poin_siswa` (
  `id` int NOT NULL,
  `siswa_id` int NOT NULL,
  `jenis` enum('prestasi','pelanggaran') NOT NULL,
  `prestasi_id` int DEFAULT NULL,
  `pelanggaran_id` int DEFAULT NULL,
  `poin` int NOT NULL,
  `tanggal` date NOT NULL,
  `keterangan` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `poin_siswa`
--

INSERT INTO `poin_siswa` (`id`, `siswa_id`, `jenis`, `prestasi_id`, `pelanggaran_id`, `poin`, `tanggal`, `keterangan`) VALUES
(3, 2, 'prestasi', NULL, NULL, 100, '2026-01-13', 'Olimpiade Matematika'),
(4, 3, 'pelanggaran', NULL, NULL, 55, '2026-01-13', 'Bolos Sekolah'),
(5, 4, 'pelanggaran', NULL, NULL, 20, '2026-01-14', 'Terlambat ');

-- --------------------------------------------------------

--
-- Table structure for table `semester`
--

CREATE TABLE `semester` (
  `id` int NOT NULL,
  `tahun_ajaran` varchar(9) NOT NULL,
  `semester` enum('ganjil','genap') NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` enum('aktif','selesai','akan_datang') DEFAULT 'akan_datang',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `setting_group` varchar(50) DEFAULT 'general',
  `setting_type` enum('text','number','boolean','json','date','time') DEFAULT 'text',
  `label` varchar(100) DEFAULT NULL,
  `description` text,
  `options` text,
  `is_public` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int NOT NULL,
  `nis` varchar(20) NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `agama` varchar(20) DEFAULT NULL,
  `alamat` text,
  `rt_rw` varchar(10) DEFAULT NULL,
  `kelurahan` varchar(50) DEFAULT NULL,
  `kecamatan` varchar(50) DEFAULT NULL,
  `kota` varchar(50) DEFAULT NULL,
  `provinsi` varchar(50) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `no_telepon` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nama_ayah` varchar(100) DEFAULT NULL,
  `nama_ibu` varchar(100) DEFAULT NULL,
  `pekerjaan_ayah` varchar(100) DEFAULT NULL,
  `pekerjaan_ibu` varchar(100) DEFAULT NULL,
  `no_telepon_ortu` varchar(15) DEFAULT NULL,
  `kelas_id` int DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','alumni','pindah','keluar','dropout') DEFAULT 'aktif',
  `tahun_masuk` year DEFAULT NULL,
  `tahun_keluar` year DEFAULT NULL,
  `total_poin_prestasi` int DEFAULT '0',
  `total_poin_pelanggaran` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nisn`, `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `agama`, `alamat`, `rt_rw`, `kelurahan`, `kecamatan`, `kota`, `provinsi`, `kode_pos`, `no_telepon`, `email`, `nama_ayah`, `nama_ibu`, `pekerjaan_ayah`, `pekerjaan_ibu`, `no_telepon_ortu`, `kelas_id`, `foto`, `status`, `tahun_masuk`, `tahun_keluar`, `total_poin_prestasi`, `total_poin_pelanggaran`, `created_at`, `updated_at`) VALUES
(2, '1511', '151103', 'Muthya Adylla', 'P', 'Anjir pasar', '2003-11-15', 'Islam', 'Jln. Hksn', NULL, NULL, NULL, NULL, NULL, NULL, '088247049266', 'muthyaadylla@gmail.com', 'Marcel', 'Micel', 'Pns', 'Irt', '0865431177833', 10, NULL, 'aktif', 2022, NULL, 300, 0, '2026-01-13 10:31:36', '2026-01-13 10:37:54'),
(3, '151166', '151155', 'Novita fitria ratnawati', 'P', 'Banjarmasin', '2004-11-13', 'Islam', 'Trisakti', NULL, NULL, NULL, NULL, NULL, NULL, '088247049266', 'novita@gmail.com', 'Edy', 'Rosya', 'Swasta', 'Irt', '086543117788', 10, NULL, 'aktif', 2022, NULL, 0, 55, '2026-01-13 10:44:33', '2026-01-14 12:52:18'),
(4, '1511699', '151157', 'Muhammad Subhan', 'L', 'Banjarmasin', '2003-11-12', 'Islam', 'Jln. Sungai Mia', NULL, NULL, NULL, NULL, NULL, NULL, '088247049211', 'subhan@gmail.com', 'Ikhya', 'Rubi', 'Swasta', 'Irt', '0865431177855', 9, NULL, 'aktif', 2022, NULL, 0, 20, '2026-01-14 12:43:47', '2026-01-14 12:45:57');

-- --------------------------------------------------------

--
-- Table structure for table `tahun_ajaran`
--

CREATE TABLE `tahun_ajaran` (
  `id` int NOT NULL,
  `tahun_ajaran` varchar(9) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status` enum('aktif','selesai','akan_datang') DEFAULT 'akan_datang',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') DEFAULT 'L',
  `nip` varchar(30) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text,
  `no_telepon` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','guru') DEFAULT 'guru',
  `jabatan` varchar(100) DEFAULT NULL,
  `bidang_studi` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('aktif','nonaktif','pensiun','pindah') DEFAULT 'aktif',
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `jenis_kelamin`, `nip`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_telepon`, `email`, `role`, `jabatan`, `bidang_studi`, `foto`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Utama', 'L', NULL, NULL, NULL, NULL, NULL, NULL, 'admin', NULL, NULL, NULL, 'aktif', '2026-01-15 06:08:56', '2026-01-08 07:50:15', '2026-01-15 06:08:56'),
(5, 'Annisa', '$2y$10$GMuYhON2RxsZpHq0tp46IeUM5NR8WEhxGMhKqXU5tKPTe8Wg/edzC', 'Annisa', 'P', '151101', 'Banjarmasin', '2003-12-15', 'Belitung Darat', '086543115555', 'Annisa@gmail.com', 'guru', 'Wali Kelas X', 'IPA', NULL, 'aktif', NULL, '2026-01-13 08:27:26', '2026-01-13 08:27:26'),
(6, 'subhan', '$2y$10$BZhfTHJWNKkmfiWMi3ki4OU0rROBe9fuQmdd8ytUZxatgaVaYDSg2', 'Muhammad Subhan', 'L', '151102', 'Banjarmasin', '2004-02-11', 'Sungai Mia', '086543115566', 'subhan@gmail.com', 'guru', 'Wali Kelas XI', 'Bahasa Indonesia', NULL, 'aktif', NULL, '2026-01-13 08:28:28', '2026-01-13 08:28:28'),
(7, 'Novita', '$2y$10$ATWcik.AJqbLT8Bu5U8D6ulWTurqv/DfHIJ3.MPxtfROobBxs6XVC', 'Novita fitria ratnawati', 'P', '151103', 'Banjarmasin', '2004-11-13', 'Trisakti', '086543115511', 'novita@gmail.com', 'guru', 'Wali Kelas XII', 'Matematika', NULL, 'aktif', NULL, '2026-01-13 08:29:35', '2026-01-13 08:29:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_absensi` (`siswa_id`,`mapel_id`,`tanggal`,`sesi`),
  ADD KEY `mapel_id` (`mapel_id`),
  ADD KEY `guru_id` (`guru_id`),
  ADD KEY `verified_by` (`verified_by`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `aktivitas_siswa`
--
ALTER TABLE `aktivitas_siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siswa_id` (`siswa_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `jadwal_kelas`
--
ALTER TABLE `jadwal_kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_jadwal` (`hari`,`sesi`,`kelas_id`,`tahun_ajaran`,`semester`),
  ADD KEY `mapel_id` (`mapel_id`),
  ADD KEY `kelas_id` (`kelas_id`),
  ADD KEY `guru_id` (`guru_id`);

--
-- Indexes for table `jam_pelajaran`
--
ALTER TABLE `jam_pelajaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_kelas` (`kode_kelas`),
  ADD KEY `wali_kelas_id` (`wali_kelas_id`);

--
-- Indexes for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_mapel` (`kode_mapel`),
  ADD KEY `guru_id` (`guru_id`),
  ADD KEY `kelas_id` (`kelas_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `poin_kategori`
--
ALTER TABLE `poin_kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `poin_pelanggaran`
--
ALTER TABLE `poin_pelanggaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siswa_id` (`siswa_id`),
  ADD KEY `ditindak_oleh` (`ditindak_oleh`),
  ADD KEY `follow_up_by` (`follow_up_by`);

--
-- Indexes for table `poin_prestasi`
--
ALTER TABLE `poin_prestasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siswa_id` (`siswa_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `approved_by` (`approved_by`);

--
-- Indexes for table `poin_siswa`
--
ALTER TABLE `poin_siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siswa_id` (`siswa_id`);

--
-- Indexes for table `semester`
--
ALTER TABLE `semester`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_semester` (`tahun_ajaran`,`semester`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nis` (`nis`),
  ADD UNIQUE KEY `nisn` (`nisn`),
  ADD KEY `kelas_id` (`kelas_id`);

--
-- Indexes for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tahun_ajaran` (`tahun_ajaran`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `nip` (`nip`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `aktivitas_siswa`
--
ALTER TABLE `aktivitas_siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal_kelas`
--
ALTER TABLE `jadwal_kelas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `jam_pelajaran`
--
ALTER TABLE `jam_pelajaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `poin_kategori`
--
ALTER TABLE `poin_kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `poin_pelanggaran`
--
ALTER TABLE `poin_pelanggaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `poin_prestasi`
--
ALTER TABLE `poin_prestasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `poin_siswa`
--
ALTER TABLE `poin_siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `semester`
--
ALTER TABLE `semester`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensi_ibfk_2` FOREIGN KEY (`mapel_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensi_ibfk_3` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `absensi_ibfk_4` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `aktivitas_siswa`
--
ALTER TABLE `aktivitas_siswa`
  ADD CONSTRAINT `aktivitas_siswa_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aktivitas_siswa_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `jadwal_kelas`
--
ALTER TABLE `jadwal_kelas`
  ADD CONSTRAINT `jadwal_kelas_ibfk_1` FOREIGN KEY (`mapel_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_kelas_ibfk_2` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jadwal_kelas_ibfk_3` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_ibfk_1` FOREIGN KEY (`wali_kelas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  ADD CONSTRAINT `mata_pelajaran_ibfk_1` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `mata_pelajaran_ibfk_2` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `poin_pelanggaran`
--
ALTER TABLE `poin_pelanggaran`
  ADD CONSTRAINT `poin_pelanggaran_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `poin_pelanggaran_ibfk_2` FOREIGN KEY (`ditindak_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `poin_pelanggaran_ibfk_3` FOREIGN KEY (`follow_up_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `poin_prestasi`
--
ALTER TABLE `poin_prestasi`
  ADD CONSTRAINT `poin_prestasi_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `poin_prestasi_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `poin_prestasi_ibfk_3` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `poin_siswa`
--
ALTER TABLE `poin_siswa`
  ADD CONSTRAINT `poin_siswa_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`);

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
