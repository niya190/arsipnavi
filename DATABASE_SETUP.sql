-- ============================================
-- SISTEM MANAJEMEN ARSIP NAVIGASI
-- SQL Database Setup untuk phpMyAdmin
-- ============================================
-- Copy semua query ini dan paste ke phpMyAdmin

-- ============================================
-- 1. CREATE TABLE: nota_dinas
-- ============================================
CREATE TABLE `nota_dinas` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_nota` varchar(100) NOT NULL,
  `tanggal_nota` date NOT NULL,
  `pengirim` varchar(255) NOT NULL,
  `tujuan` varchar(255) NOT NULL,
  `perihal` varchar(255) NOT NULL,
  `isi_nota` longtext NOT NULL,
  `file_path` varchar(255) NULL,
  `status` enum('draft','terkirim','diterima','diproses','selesai') NOT NULL DEFAULT 'draft',
  `kategori` varchar(100) NOT NULL,
  `urgensi` enum('rendah','sedang','tinggi','sangat_tinggi') NOT NULL,
  `created_by` int(11) UNSIGNED NULL,
  `updated_by` int(11) UNSIGNED NULL,
  `created_at` datetime NULL,
  `updated_at` datetime NULL,
  `deleted_at` datetime NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_nota` (`nomor_nota`),
  KEY `status` (`status`),
  KEY `urgensi` (`urgensi`),
  KEY `tanggal_nota` (`tanggal_nota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. CREATE TABLE: perlengkapan_navigasi
-- ============================================
CREATE TABLE `perlengkapan_navigasi` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_perlengkapan` varchar(255) NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `tipe_navigasi` enum('gps','kompas','peta','alat_ukur','radar','sonar') NOT NULL,
  `deskripsi` longtext NOT NULL,
  `lokasi_penyimpanan` varchar(255) NOT NULL,
  `jumlah_total` int(11) UNSIGNED NOT NULL,
  `jumlah_tersedia` int(11) UNSIGNED NOT NULL,
  `kondisi` enum('baik','cukup','rusak_ringan','rusak_berat') NOT NULL,
  `merk` varchar(100) NOT NULL,
  `nomor_seri` varchar(100) NULL,
  `tanggal_perolehan` date NOT NULL,
  `harga_perolehan` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tanggal_kalibrasi_terakhir` date NULL,
  `status` enum('aktif','tidak_aktif','perbaikan') NOT NULL DEFAULT 'aktif',
  `catatan` text NULL,
  `foto_path` varchar(255) NULL,
  `created_by` int(11) UNSIGNED NULL,
  `updated_by` int(11) UNSIGNED NULL,
  `created_at` datetime NULL,
  `updated_at` datetime NULL,
  `deleted_at` datetime NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_barang` (`kode_barang`),
  KEY `tipe_navigasi` (`tipe_navigasi`),
  KEY `status` (`status`),
  KEY `kondisi` (`kondisi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. CREATE TABLE: arsip_navigasi
-- ============================================
CREATE TABLE `arsip_navigasi` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_file` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `tipe_dokumen` enum('nota_dinas','laporan','manual','panduan','memo') NOT NULL,
  `deskripsi` longtext NOT NULL,
  `tanggal_dokumen` date NOT NULL,
  `tahun_dokumen` int(4) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `tag` varchar(255) NULL,
  `penulis` varchar(255) NOT NULL,
  `ukuran_file` int(11) UNSIGNED NULL,
  `format_file` varchar(10) NOT NULL,
  `status` enum('aktif','arsip','revisi') NOT NULL DEFAULT 'aktif',
  `akses_level` enum('publik','internal','rahasia') NOT NULL DEFAULT 'internal',
  `created_by` int(11) UNSIGNED NULL,
  `updated_by` int(11) UNSIGNED NULL,
  `created_at` datetime NULL,
  `updated_at` datetime NULL,
  `deleted_at` datetime NULL,
  PRIMARY KEY (`id`),
  KEY `tipe_dokumen` (`tipe_dokumen`),
  KEY `tahun_dokumen` (`tahun_dokumen`),
  KEY `kategori` (`kategori`),
  KEY `status` (`status`),
  KEY `akses_level` (`akses_level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. CREATE TABLE: users
-- ============================================
CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pegawai') NOT NULL DEFAULT 'pegawai',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime NULL,
  `updated_at` datetime NULL,
  PRIMARY KEY (`id`),
  KEY `email` (`email`),
  KEY `role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT DEFAULT USERS
-- ============================================
INSERT INTO `users` (`nama`, `email`, `password`, `role`, `status`, `created_at`) VALUES
('Admin Sistem', 'admin@example.com', '$2y$10$hTyB2nXGEVzXYLXNzB8gOuczLwzXOQc8lSXVYxXDLfQEe8JNKfZva', 'admin', 'aktif', NOW()),
('Pegawai Arsip', 'pegawai@example.com', '$2y$10$hTyB2nXGEVzXYLXNzB8gOuczLwzXOQc8lSXVYxXDLfQEe8JNKfZva', 'pegawai', 'aktif', NOW());

-- ============================================
-- SELESAI - Database siap digunakan!
-- ============================================
