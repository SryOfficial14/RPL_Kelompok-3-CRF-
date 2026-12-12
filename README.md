# Sistem Change Request Form (CRF) & Pemeliharaan — SIFIN v1.3.0

Aplikasi web berbasis **PHP 8 + PDO + MySQL (Localhost)** untuk pengelolaan **Change Request Form (CRF)**, keputusan **Change Advisory Board (CAB)**, dan **Maintenance Log** pada **Sistem Informasi Inventaris (SIFIN) v1.3.0**.

Proyek ini disusun untuk memenuhi tugas **Pertemuan 14 — Pelepasan & Pemeliharaan Perangkat Lunak** mata kuliah **Rekayasa Perangkat Lunak (RPL)**, Program Studi **D3 Manajemen Informatika (PSDKU Pelalawan)**, Jurusan Teknologi Informasi, **Politeknik Negeri Padang**.

---

## Anggota Kelompok 3

| Nama | NIM |
| :--- | :--- |
| Arib Alfakhri | 2501141001 |
| Surya Adi Pratama | 2501143006 |
| Nurma Riska Alivia | 2501142003 |
| Rida Putri Aulia | 2501142001 |

**Dosen Pembimbing:** Fajar Sidqi, S.Kom., M.Kom

---

## Fitur Utama

1. **Formulir Permintaan Perubahan (CRF)** — 10 komponen lengkap sesuai standar RPL Pertemuan 14 (Nomor CR otomatis, Tanggal Pengajuan, Nama Pemohon, Judul Perubahan, Jenis Perubahan, Deskripsi Perubahan, Analisis Dampak, Prioritas, Keputusan CAB, Catatan CAB) + Target Versi SemVer.
2. **Manajemen & Review CAB (CRUD)** — Tambah, ubah keputusan CAB (`Diterima`, `Ditolak`, `Ditunda`), filter berdasarkan jenis/prioritas/status, dan pencarian cepat.
3. **Cetak Dokumen CRF Siap PDF** — Halaman cetak formal (`cetak.php`) lengkap dengan kop Politeknik Negeri Padang, checkbox keputusan CAB, dan kolom tanda tangan.
4. **Maintenance Log & Riwayat Versi (SemVer)** — Pencatatan 4 ragam pemeliharaan (`Corrective`, `Adaptive`, `Perfective`, `Preventive`) yang sudah terisi data awal dari laporan SIFIN v1.3.0.
5. **Keamanan Dasar** — Menggunakan **PDO Prepared Statement**, sanitasi output (`htmlspecialchars`), proteksi CSRF token, dan `.htaccess` (`Options -Indexes`).

---

## Cara Menjalankan di Localhost (Laragon / XAMPP)

1. Ekstrak seluruh isi proyek ke folder server lokal:
   - **Laragon:** `C:\laragon\www\RPL_Kelompok-3-CRF--`
   - **XAMPP:** `C:\xampp\htdocs\RPL_Kelompok-3-CRF--`
2. Jalankan layanan **Apache** dan **MySQL** melalui Laragon atau XAMPP Control Panel.
3. Siapkan database `crf_sifin` dengan salah satu cara berikut:
   - **Cara Otomatis (Disarankan):** Buka browser ke `http://localhost/RPL_Kelompok-3-CRF--/install.php` — database, tabel, dan data awal SIFIN v1.3.0 langsung dibuat otomatis.
   - **Cara Manual (phpMyAdmin):** Import berkas `database/crf_sifin.sql`.
4. Buka aplikasi di browser:
   `http://localhost/RPL_Kelompok-3-CRF--/`

> **Catatan:** Jika MySQL lokal Anda menggunakan password (bukan kosong), sesuaikan `DB_USER` dan `DB_PASS` pada berkas `config/database.php`.

---

## Struktur Direktori

```text
RPL_Kelompok-3-CRF--/
├── assets/
│   └── css/
│       └── style.css          # Stylesheet offline-ready
├── config/
│   └── database.php           # Koneksi PDO & helper keamanan (CSRF, escape)
├── database/
│   └── crf_sifin.sql          # Skema tabel & data awal SIFIN v1.3.0
├── includes/
│   ├── header.php             # Header & navigasi
│   └── footer.php             # Footer kredit Kelompok 3
├── .gitignore                 # Daftar file yang diabaikan Git
├── .htaccess                  # Proteksi direktori (Options -Indexes)
├── cetak.php                  # Halaman cetak dokumen CRF (PDF/Print)
├── form.php                   # Formulir pengajuan & edit CRF
├── index.php                  # Dashboard statistik & daftar CRF
├── install.php                # Installer database otomatis 1-klik
├── maintenance.php            # Maintenance Log & Riwayat Versi SemVer
├── proses.php                 # Handler POST (CRUD CRF & Maintenance Log)
└── README.md                  # Dokumentasi proyek
```
