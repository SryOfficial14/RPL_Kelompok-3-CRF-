-- ============================================================================
-- Database: crf_sifin
-- Sistem Pengelolaan Change Request Form (CRF) & Maintenance Log
-- Studi Kasus: Sistem Informasi Inventaris (SIFIN) v1.3.0
-- Kelompok 3 - D3 Manajemen Informatika (PSDKU Pelalawan)
-- Politeknik Negeri Padang - 2026
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `crf_sifin`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `crf_sifin`;

-- ----------------------------------------------------------------------------
-- Tabel: change_requests (Formulir Permintaan Perubahan / CRF)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `change_requests` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_cr` VARCHAR(30) NOT NULL,
  `tanggal_pengajuan` DATE NOT NULL,
  `nama_pemohon` VARCHAR(150) NOT NULL,
  `judul_perubahan` VARCHAR(255) NOT NULL,
  `jenis_perubahan` ENUM('Corrective', 'Adaptive', 'Perfective', 'Preventive') NOT NULL,
  `deskripsi_perubahan` TEXT NOT NULL,
  `analisis_dampak` TEXT NOT NULL,
  `prioritas` ENUM('Rendah', 'Sedang', 'Tinggi', 'Kritis') NOT NULL DEFAULT 'Sedang',
  `keputusan_cab` ENUM('Diterima', 'Ditolak', 'Ditunda') NOT NULL DEFAULT 'Ditunda',
  `catatan_cab` TEXT NULL,
  `target_versi` VARCHAR(20) NULL DEFAULT 'v1.3.0',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nomor_cr` (`nomor_cr`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel: maintenance_logs (Catatan Pemeliharaan SIFIN)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `maintenance_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tanggal` DATE NOT NULL,
  `jenis` ENUM('Corrective', 'Adaptive', 'Perfective', 'Preventive') NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `pelaku` VARCHAR(100) NOT NULL,
  `versi` VARCHAR(20) NOT NULL,
  `nomor_cr` VARCHAR(30) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Data Awal: change_requests (Sesuai Laporan RPL Pertemuan 14 Kelompok 3)
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO `change_requests`
  (`nomor_cr`, `tanggal_pengajuan`, `nama_pemohon`, `judul_perubahan`, `jenis_perubahan`, `deskripsi_perubahan`, `analisis_dampak`, `prioritas`, `keputusan_cab`, `catatan_cab`, `target_versi`)
VALUES
  (
    'CR-2026-001',
    '2026-11-08',
    'Arib Alfakhri (Tim Pengembang SIFIN — D3 Manajemen Informatika)',
    'Perbaikan Validasi Perhitungan Sisa Stok pada Transaksi Keluar & Peminjaman',
    'Corrective',
    'Memperbaiki kesalahan logika pengurangan sisa stok barang pada BarangKeluarModel.php dan PeminjamanModel.php agar jumlah stok di database sifin selalu sinkron dengan transaksi keluar dan peminjaman.',
    '• Dampak Teknis: Pembaruan logika query pada BarangKeluarModel.php dan PeminjamanModel.php tanpa mengubah struktur tabel inti.
• Dampak Waktu & Biaya: Estimasi pengerjaan 2 hari kerja, tanpa biaya tambahan.
• Analisis Risiko: Risiko sedang; dimitigasi dengan backup database sifin.sql dan pengujian di lingkungan staging lokal.',
    'Tinggi',
    'Diterima',
    'Disetujui untuk segera diperbaiki pada rilis patch v1.2.1 karena berdampak langsung pada keakuratan stok inventaris.',
    'v1.2.1'
  ),
  (
    'CR-2026-002',
    '2026-11-12',
    'Surya Adi Pratama (Tim Pengembang SIFIN — D3 Manajemen Informatika)',
    'Penerapan Proteksi Direktori .htaccess dan Prepared Statement PDO',
    'Preventive',
    'Menambahkan berkas .htaccess (Options -Indexes) pada direktori root dan folder app/ untuk memblokir akses langsung ke direktori sistem, serta memastikan seluruh akses database menggunakan prepared statement PDO untuk mencegah SQL Injection.',
    '• Dampak Teknis: Penambahan file konfigurasi .htaccess dan refactoring query pada layer Model menggunakan PDO prepared statement.
• Dampak Waktu & Biaya: Estimasi pengerjaan 3 hari kerja, tanpa biaya lisensi tambahan.
• Analisis Risiko: Risiko rendah; tetap kompatibel dengan arsitektur PHP MVC SIFIN.',
    'Tinggi',
    'Diterima',
    'Disetujui untuk rilis v1.2.1 sebagai langkah penguatan keamanan dasar aplikasi sebelum penambahan modul laporan.',
    'v1.2.1'
  ),
  (
    'CR-2026-003',
    '2026-11-16',
    'Rida Putri Aulia (Tim Pengembang SIFIN — D3 Manajemen Informatika)',
    'Penyesuaian Konfigurasi BASEURL dan Kompatibilitas PHP 8.3 pada Laragon',
    'Adaptive',
    'Menyesuaikan konfigurasi BASEURL pada app/config/config.php dan memperbarui sintaks yang usang agar aplikasi SIFIN berjalan optimal pada lingkungan PHP 8.3 dan MySQL 8.4 di Laragon/XAMPP.',
    '• Dampak Teknis: Penyesuaian file app/config/config.php dan pemeriksaan kompatibilitas ekstensi pdo_mysql, gd, serta mbstring.
• Dampak Waktu & Biaya: Estimasi pengerjaan 1 hari kerja, tanpa biaya tambahan.
• Analisis Risiko: Risiko rendah; diuji langsung pada staging lokal Laragon.',
    'Sedang',
    'Diterima',
    'Disetujui dan diterapkan bersama rilis v1.2.1 agar lingkungan pengembangan dan produksi konsisten pada PHP 8.3.',
    'v1.2.1'
  ),
  (
    'CR-2026-004',
    '2026-12-04',
    'Nurma Riska Alivia (Tim Pengembang SIFIN — D3 Manajemen Informatika)',
    'Penambahan Fitur Lihat Laporan dan Ekspor Dokumen PDF pada SIFIN',
    'Perfective',
    'Menambahkan antarmuka pratinjau lihatlaporan.php pada modul Barang, Kategori, dan Barang Masuk serta menu Laporan terpusat berbasis pustaka FPDF v1.9 agar admin dan petugas dapat mencetak rekapitulasi data inventaris secara langsung dari sistem.',
    '• Dampak Teknis: Penambahan Laporan.php, LaporanModel.php, pustaka app/fpdf19, dan pembaruan view pada Barang, Kategori, serta barangmasuk. Tidak mengubah skema 15 tabel inti pada database sifin.
• Dampak Waktu & Biaya: Estimasi pengerjaan 5 hari kerja tanpa biaya lisensi tambahan (menggunakan FPDF open-source).
• Analisis Risiko: Risiko rendah; potensi pergeseran margin cetak PDF dimitigasi dengan pengaturan lebar sel FPDF dan stylesheet paper.css.',
    'Tinggi',
    'Diterima',
    'Disetujui untuk dimasukkan ke rilis v1.3.0. Pastikan informasi tanggal cetak dan identitas petugas tampil jelas pada dokumen laporan.',
    'v1.3.0'
  ),
  (
    'CR-2026-005',
    '2026-12-11',
    'Tim Pengembang SIFIN — Kelompok 3 (D3 Manajemen Informatika)',
    'Migrasi Enkripsi Password Bcrypt dan Otomasi Kartu Kendali stok_mutasi',
    'Adaptive',
    'Melakukan migrasi menyeluruh enkripsi password menggunakan password_hash (bcrypt) pada seluruh akun tabel users, perbaikan enum role, serta mengaktifkan pencatatan otomatis ke tabel stok_mutasi pada setiap transaksi inventaris.',
    '• Dampak Teknis: Perubahan struktur autentikasi (breaking change) dan modifikasi skema tabel transaksi serta trigger/logika stok_mutasi pada database sifin.
• Dampak Waktu & Biaya: Estimasi pengerjaan 10 hari kerja, membutuhkan sesi migrasi data pengguna.
• Analisis Risiko: Risiko tinggi karena bersifat breaking change terhadap data akun pengguna lama; membutuhkan Rollback Plan khusus.',
    'Sedang',
    'Ditunda',
    'Ditunda ke rencana rilis Major v2.0.0 (2027) karena bersifat breaking change dan memerlukan migrasi menyeluruh akun pengguna.',
    'v2.0.0'
  );

-- ----------------------------------------------------------------------------
-- Data Awal: maintenance_logs (Sesuai Tabel 4.4 Laporan RPL Kelompok 3)
-- ----------------------------------------------------------------------------
INSERT INTO `maintenance_logs` (`tanggal`, `jenis`, `deskripsi`, `pelaku`, `versi`, `nomor_cr`)
SELECT * FROM (
  SELECT '2026-11-10' AS tanggal, 'Corrective' AS jenis, 'Memperbaiki bug perhitungan sisa stok barang pada BarangKeluarModel.php dan PeminjamanModel.php.' AS deskripsi, 'Nurma (Dev)' AS pelaku, 'v1.2.1' AS versi, 'CR-2026-001' AS nomor_cr
  UNION ALL
  SELECT '2026-11-15', 'Preventive', 'Menambahkan berkas .htaccess (Options -Indexes) pada root dan folder app/ serta menerapkan prepared statement PDO.', 'Nurma (Dev)', 'v1.2.1', 'CR-2026-002'
  UNION ALL
  SELECT '2026-11-18', 'Adaptive', 'Menyesuaikan konfigurasi BASEURL pada app/config/config.php dan kompatibilitas PHP 8.3 pada lingkungan Laragon.', 'Nurma (Dev)', 'v1.2.1', 'CR-2026-003'
  UNION ALL
  SELECT '2026-12-06', 'Perfective', 'Mengintegrasikan pustaka fpdf19 dan membuat view lihatlaporan.php pada modul Barang, Kategori, dan Barang Masuk.', 'Nurma (Dev)', 'v1.3.0', 'CR-2026-004'
  UNION ALL
  SELECT '2026-12-10', 'Perfective', 'Menambahkan controller Laporan.php, LaporanModel.php, dan melaksanakan pengujian cetak laporan sebelum rilis.', 'Tim QA & Dev', 'v1.3.0', 'CR-2026-004'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM `maintenance_logs` LIMIT 1);
