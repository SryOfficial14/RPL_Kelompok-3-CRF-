# CRF & Pemeliharaan — SIFIN (Sistem Informasi Inventaris v1.3.0)

[![Live Demo](https://img.shields.io/badge/Live%20Demo-GitHub%20Pages-0f2942?style=for-the-badge&logo=github)](https://sryofficial14.github.io/RPL_Kelompok-3-CRF-/)

Aplikasi web **Change Request Form (CRF)**, **Maintenance Log**, dan **Dokumen Pelepasan SIFIN v1.3.0** berbasis **HTML, CSS, dan JavaScript (Statis)** yang dapat dijalankan langsung melalui **GitHub Pages** maupun **browser/localhost** tanpa perlu server PHP atau MySQL.

Disusun untuk memenuhi tugas **Pertemuan 14 — Pelepasan & Pemeliharaan Perangkat Lunak** mata kuliah **Rekayasa Perangkat Lunak (RPL)**, Program Studi **D3 Manajemen Informatika (PSDKU Pelalawan)**, Jurusan Teknologi Informasi, **Politeknik Negeri Padang**.

---

## Akses Aplikasi (Live Link)

Klik tautan berikut untuk membuka aplikasi secara langsung di browser:

👉 **[https://sryofficial14.github.io/RPL_Kelompok-3-CRF-/](https://sryofficial14.github.io/RPL_Kelompok-3-CRF-/)**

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

## Struktur Proyek

```text
RPL_Kelompok-3-CRF-/
├── index.html   # Antarmuka utama (Dashboard CRF, Formulir CRF, Maintenance Log, Dokumen Rilis)
├── style.css    # Gaya tampilan & format cetak PDF (@media print)
├── script.js    # Logika aplikasi, penyimpanan localStorage, cetak CRF, dan ekspor CSV
└── README.md    # Dokumentasi proyek
```

---

## Fitur Utama

1. **Dashboard & Daftar CRF** — Statistik pengajuan, grafik distribusi 4 ragam pemeliharaan (`Corrective`, `Adaptive`, `Perfective`, `Preventive`), filter/pencarian, dan ekspor ke **CSV**.
2. **Formulir Permintaan Perubahan (CRF)** — 10 komponen lengkap sesuai standar RPL Pertemuan 14 (`Nomor CR` otomatis, `Tanggal Pengajuan`, `Nama Pemohon`, `Judul Perubahan`, `Jenis Perubahan`, `Deskripsi Perubahan`, `Analisis Dampak`, `Prioritas`, `Keputusan CAB`, `Catatan CAB`) + Target Versi SemVer.
3. **Cetak / Simpan PDF** — Pratinjau dokumen CRF resmi lengkap dengan kop Politeknik Negeri Padang, checkbox keputusan CAB, dan kolom tanda tangan.
4. **Maintenance Log & Riwayat Versi (SemVer)** — Sudah terisi data awal `CR-2026-001` s.d. `CR-2026-005` dan riwayat pemeliharaan SIFIN `v1.0.0` hingga `v2.0.0`.
5. **Dokumen Rilis v1.3.0** — Memuat *Release Notes (CHANGELOG)*, *Rollback Plan*, dan *Deployment Checklist* interaktif.
