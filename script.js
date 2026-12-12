/* ============================================================================
   Sistem Change Request Form (CRF) & Pemeliharaan — SIFIN v1.3.0
   Kelompok 3 — D3 Manajemen Informatika (PSDKU Pelalawan)
   Politeknik Negeri Padang (2026)
   Penyimpanan: Browser localStorage (langsung jalan di GitHub Pages & Localhost)
   ============================================================================ */

const STORAGE_KEYS = {
  CR: 'sifin_crf_requests_v1',
  LOGS: 'sifin_crf_maintenance_logs_v1',
  CHECKLIST: 'sifin_crf_deploy_checklist_v1'
};

// ----------------------------------------------------------------------------
// DATA AWAL (Sesuai Laporan RPL Pertemuan 14 Kelompok 3 — SIFIN v1.3.0)
// ----------------------------------------------------------------------------
const DEFAULT_CRS = [
  {
    id: 1,
    nomor_cr: 'CR-2026-001',
    tanggal_pengajuan: '2026-11-08',
    nama_pemohon: 'Arib Alfakhri (Tim Pengembang SIFIN — D3 Manajemen Informatika)',
    judul_perubahan: 'Perbaikan Validasi Perhitungan Sisa Stok pada Transaksi Keluar & Peminjaman',
    jenis_perubahan: 'Corrective',
    deskripsi_perubahan: 'Memperbaiki kesalahan logika pengurangan sisa stok barang pada BarangKeluarModel.php dan PeminjamanModel.php agar jumlah stok di database sifin selalu sinkron dengan transaksi keluar dan peminjaman.',
    analisis_dampak: '• Dampak Teknis: Pembaruan logika query pada BarangKeluarModel.php dan PeminjamanModel.php tanpa mengubah struktur tabel inti.\n• Dampak Waktu & Biaya: Estimasi pengerjaan 2 hari kerja, tanpa biaya tambahan.\n• Analisis Risiko: Risiko sedang; dimitigasi dengan backup database sifin.sql dan pengujian di lingkungan staging lokal.',
    prioritas: 'Tinggi',
    keputusan_cab: 'Diterima',
    catatan_cab: 'Disetujui untuk segera diperbaiki pada rilis patch v1.2.1 karena berdampak langsung pada keakuratan stok inventaris.',
    target_versi: 'v1.2.1'
  },
  {
    id: 2,
    nomor_cr: 'CR-2026-002',
    tanggal_pengajuan: '2026-11-12',
    nama_pemohon: 'Surya Adi Pratama (Tim Pengembang SIFIN — D3 Manajemen Informatika)',
    judul_perubahan: 'Penerapan Proteksi Direktori .htaccess dan Prepared Statement PDO',
    jenis_perubahan: 'Preventive',
    deskripsi_perubahan: 'Menambahkan berkas .htaccess (Options -Indexes) pada direktori root dan folder app/ untuk memblokir akses langsung ke direktori sistem, serta memastikan seluruh akses database menggunakan prepared statement PDO untuk mencegah SQL Injection.',
    analisis_dampak: '• Dampak Teknis: Penambahan file konfigurasi .htaccess dan refactoring query pada layer Model menggunakan PDO prepared statement.\n• Dampak Waktu & Biaya: Estimasi pengerjaan 3 hari kerja, tanpa biaya lisensi tambahan.\n• Analisis Risiko: Risiko rendah; tetap kompatibel dengan arsitektur PHP MVC SIFIN.',
    prioritas: 'Tinggi',
    keputusan_cab: 'Diterima',
    catatan_cab: 'Disetujui untuk rilis v1.2.1 sebagai langkah penguatan keamanan dasar aplikasi sebelum penambahan modul laporan.',
    target_versi: 'v1.2.1'
  },
  {
    id: 3,
    nomor_cr: 'CR-2026-003',
    tanggal_pengajuan: '2026-11-16',
    nama_pemohon: 'Rida Putri Aulia (Tim Pengembang SIFIN — D3 Manajemen Informatika)',
    judul_perubahan: 'Penyesuaian Konfigurasi BASEURL dan Kompatibilitas PHP 8.3 pada Laragon',
    jenis_perubahan: 'Adaptive',
    deskripsi_perubahan: 'Menyesuaikan konfigurasi BASEURL pada app/config/config.php dan memperbarui sintaks yang usang agar aplikasi SIFIN berjalan optimal pada lingkungan PHP 8.3 dan MySQL 8.4 di Laragon/XAMPP.',
    analisis_dampak: '• Dampak Teknis: Penyesuaian file app/config/config.php dan pemeriksaan kompatibilitas ekstensi pdo_mysql, gd, serta mbstring.\n• Dampak Waktu & Biaya: Estimasi pengerjaan 1 hari kerja, tanpa biaya tambahan.\n• Analisis Risiko: Risiko rendah; diuji langsung pada staging lokal Laragon.',
    prioritas: 'Sedang',
    keputusan_cab: 'Diterima',
    catatan_cab: 'Disetujui dan diterapkan bersama rilis v1.2.1 agar lingkungan pengembangan dan produksi konsisten pada PHP 8.3.',
    target_versi: 'v1.2.1'
  },
  {
    id: 4,
    nomor_cr: 'CR-2026-004',
    tanggal_pengajuan: '2026-12-04',
    nama_pemohon: 'Nurma Riska Alivia (Tim Pengembang SIFIN — D3 Manajemen Informatika)',
    judul_perubahan: 'Penambahan Fitur Lihat Laporan dan Ekspor Dokumen PDF pada SIFIN',
    jenis_perubahan: 'Perfective',
    deskripsi_perubahan: 'Menambahkan antarmuka pratinjau lihatlaporan.php pada modul Barang, Kategori, dan Barang Masuk serta menu Laporan terpusat berbasis pustaka FPDF v1.9 agar admin dan petugas dapat mencetak rekapitulasi data inventaris secara langsung dari sistem.',
    analisis_dampak: '• Dampak Teknis: Penambahan Laporan.php, LaporanModel.php, pustaka app/fpdf19, dan pembaruan view pada Barang, Kategori, serta barangmasuk. Tidak mengubah skema 15 tabel inti pada database sifin.\n• Dampak Waktu & Biaya: Estimasi pengerjaan 5 hari kerja tanpa biaya lisensi tambahan (menggunakan FPDF open-source).\n• Analisis Risiko: Risiko rendah; potensi pergeseran margin cetak PDF dimitigasi dengan pengaturan lebar sel FPDF dan stylesheet paper.css.',
    prioritas: 'Tinggi',
    keputusan_cab: 'Diterima',
    catatan_cab: 'Disetujui untuk dimasukkan ke rilis v1.3.0. Pastikan informasi tanggal cetak dan identitas petugas tampil jelas pada dokumen laporan.',
    target_versi: 'v1.3.0'
  },
  {
    id: 5,
    nomor_cr: 'CR-2026-005',
    tanggal_pengajuan: '2026-12-11',
    nama_pemohon: 'Tim Pengembang SIFIN — Kelompok 3 (D3 Manajemen Informatika)',
    judul_perubahan: 'Migrasi Enkripsi Password Bcrypt dan Otomasi Kartu Kendali stok_mutasi',
    jenis_perubahan: 'Adaptive',
    deskripsi_perubahan: 'Melakukan migrasi menyeluruh enkripsi password menggunakan password_hash (bcrypt) pada seluruh akun tabel users, perbaikan enum role, serta mengaktifkan pencatatan otomatis ke tabel stok_mutasi pada setiap transaksi inventaris.',
    analisis_dampak: '• Dampak Teknis: Perubahan struktur autentikasi (breaking change) dan modifikasi skema tabel transaksi serta trigger/logika stok_mutasi pada database sifin.\n• Dampak Waktu & Biaya: Estimasi pengerjaan 10 hari kerja, membutuhkan sesi migrasi data pengguna.\n• Analisis Risiko: Risiko tinggi karena bersifat breaking change terhadap data akun pengguna lama; membutuhkan Rollback Plan khusus.',
    prioritas: 'Sedang',
    keputusan_cab: 'Ditunda',
    catatan_cab: 'Ditunda ke rencana rilis Major v2.0.0 (2027) karena bersifat breaking change dan memerlukan migrasi menyeluruh akun pengguna.',
    target_versi: 'v2.0.0'
  }
];

const DEFAULT_LOGS = [
  { id: 1, tanggal: '2026-11-10', jenis: 'Corrective', deskripsi: 'Memperbaiki bug perhitungan sisa stok barang pada BarangKeluarModel.php dan PeminjamanModel.php.', pelaku: 'Nurma (Dev)', versi: 'v1.2.1', nomor_cr: 'CR-2026-001' },
  { id: 2, tanggal: '2026-11-15', jenis: 'Preventive', deskripsi: 'Menambahkan berkas .htaccess (Options -Indexes) pada root dan folder app/ serta menerapkan prepared statement PDO.', pelaku: 'Nurma (Dev)', versi: 'v1.2.1', nomor_cr: 'CR-2026-002' },
  { id: 3, tanggal: '2026-11-18', jenis: 'Adaptive', deskripsi: 'Menyesuaikan konfigurasi BASEURL pada app/config/config.php dan kompatibilitas PHP 8.3 pada lingkungan Laragon.', pelaku: 'Nurma (Dev)', versi: 'v1.2.1', nomor_cr: 'CR-2026-003' },
  { id: 4, tanggal: '2026-12-06', jenis: 'Perfective', deskripsi: 'Mengintegrasikan pustaka fpdf19 dan membuat view lihatlaporan.php pada modul Barang, Kategori, dan Barang Masuk.', pelaku: 'Nurma (Dev)', versi: 'v1.3.0', nomor_cr: 'CR-2026-004' },
  { id: 5, tanggal: '2026-12-10', jenis: 'Perfective', deskripsi: 'Menambahkan controller Laporan.php, LaporanModel.php, dan melaksanakan pengujian cetak laporan sebelum rilis.', pelaku: 'Tim QA & Dev', versi: 'v1.3.0', nomor_cr: 'CR-2026-004' }
];

const VERSION_HISTORY = [
  { versi: 'v1.0.0', jenis: 'Major (Rilis Awal)', tanggal: '2026-10-15', desc: 'Rilis dasar: modul autentikasi (Login, Logout, Users), dashboard Home, serta pengelolaan data master (Barang, Kategori, Lokasi, Supplier).' },
  { versi: 'v1.1.0', jenis: 'Minor', tanggal: '2026-10-28', desc: 'Penambahan modul transaksi inventaris Barang Masuk (barang_masuk) dan Barang Keluar (barang_keluar) beserta detail item.' },
  { versi: 'v1.2.0', jenis: 'Minor', tanggal: '2026-11-05', desc: 'Penambahan modul Peminjaman (peminjam, peminjaman, pengembalian) serta komponen notifikasi pesan status (Flasher).' },
  { versi: 'v1.2.1', jenis: 'Patch', tanggal: '2026-11-18', desc: 'Perbaikan validasi stok pada transaksi keluar/peminjaman, penerapan prepared statement PDO, serta penambahan proteksi direktori .htaccess.' },
  { versi: 'v1.3.0', jenis: 'Minor (Saat Ini)', tanggal: '2026-12-11', desc: 'Penambahan fitur Lihat Laporan (lihatlaporan.php pada Barang, Kategori, Barang Masuk) serta modul Laporan terintegrasi pustaka FPDF v1.9.' },
  { versi: 'v2.0.0', jenis: 'Major (Rencana)', tanggal: 'Rencana 2027', desc: 'Migrasi menyeluruh enkripsi password bcrypt pada seluruh akun pengguna dan pencatatan otomatis kartu kendali stok_mutasi.' }
];

const DEFAULT_CHECKLIST = [
  { no: 1, langkah: 'Lakukan pencadangan (backup) database MySQL sifin (sifin.sql) dan arsip kode sumber versi v1.2.1.', pic: 'DBA / Developer', done: true },
  { no: 2, langkah: 'Terapkan code freeze pada seluruh berkas di direktori app/controllers, app/models, dan app/views.', pic: 'Dev Lead', done: true },
  { no: 3, langkah: 'Verifikasi konfigurasi PHP 8.3 dan pastikan ekstensi pdo_mysql, gd, serta mbstring aktif untuk FPDF.', pic: 'Admin Server', done: true },
  { no: 4, langkah: 'Unggah (deploy) pembaruan berkas Laporan.php, LaporanModel.php, folder fpdf19, dan view laporan ke server.', pic: 'Developer', done: true },
  { no: 5, langkah: 'Lakukan verifikasi halaman Login, sesi autentikasi pengguna, serta tampilan dashboard Home.', pic: 'QA / Tester', done: true },
  { no: 6, langkah: 'Uji alur tombol Lihat Laporan dan generate PDF pada modul Barang, Kategori, Barang Masuk, dan menu Laporan.', pic: 'QA / Tester', done: true },
  { no: 7, langkah: 'Pantau error log Apache/PHP selama 24 jam pascapenerapan untuk memastikan tidak ada kesalahan runtime.', pic: 'Developer', done: true }
];

// ----------------------------------------------------------------------------
// STATE & STORAGE HELPERS
// ----------------------------------------------------------------------------
let changeRequests = loadData(STORAGE_KEYS.CR, DEFAULT_CRS);
let maintenanceLogs = loadData(STORAGE_KEYS.LOGS, DEFAULT_LOGS);
let deployChecklist = loadData(STORAGE_KEYS.CHECKLIST, DEFAULT_CHECKLIST);

function loadData(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) {
      localStorage.setItem(key, JSON.stringify(fallback));
      return JSON.parse(JSON.stringify(fallback));
    }
    const parsed = JSON.parse(raw);
    return Array.isArray(parsed) ? parsed : JSON.parse(JSON.stringify(fallback));
  } catch (err) {
    return JSON.parse(JSON.stringify(fallback));
  }
}

function saveData(key, value) {
  try {
    localStorage.setItem(key, JSON.stringify(value));
  } catch (err) {
    showToast('Gagal menyimpan ke penyimpanan browser.', 'danger');
  }
}

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function formatDateId(isoDate) {
  if (!isoDate) return '-';
  const parts = isoDate.split('-');
  if (parts.length !== 3) return isoDate;
  const bulan = [
    '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];
  const m = parseInt(parts[1], 10);
  return `${parts[2]} ${bulan[m] || parts[1]} ${parts[0]}`;
}

function formatDateSlash(isoDate) {
  if (!isoDate) return '-';
  const parts = isoDate.split('-');
  if (parts.length !== 3) return isoDate;
  return `${parts[1]}/${parts[2]}/${parts[0]}`;
}

function todayIso() {
  const d = new Date();
  const y = d.getFullYear();
  const m = String(d.getMonth() + 1).padStart(2, '0');
  const day = String(d.getDate()).padStart(2, '0');
  return `${y}-${m}-${day}`;
}

function generateNextCrNumber() {
  const year = new Date().getFullYear();
  const prefix = `CR-${year}-`;
  let maxNum = 0;
  changeRequests.forEach((cr) => {
    const match = String(cr.nomor_cr).match(/^CR-\d{4}-(\d+)$/);
    if (match) {
      const n = parseInt(match[1], 10);
      if (n > maxNum) maxNum = n;
    }
  });
  return `${prefix}${String(maxNum + 1).padStart(3, '0')}`;
}

let toastTimer = null;
function showToast(message, type = 'success') {
  const el = document.getElementById('toast');
  el.textContent = message;
  el.className = `toast toast-${type}`;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => {
    el.classList.add('hidden');
  }, 4000);
}

// ----------------------------------------------------------------------------
// TAB NAVIGATION
// ----------------------------------------------------------------------------
function switchTab(tabName) {
  document.querySelectorAll('.nav-link').forEach((btn) => {
    btn.classList.toggle('active', btn.dataset.tab === tabName);
  });
  document.querySelectorAll('.tab-panel').forEach((panel) => {
    panel.classList.toggle('active', panel.id === `tab-${tabName}`);
  });
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ----------------------------------------------------------------------------
// RENDER: DASHBOARD, CHART & DAFTAR CRF
// ----------------------------------------------------------------------------
function renderStatsAndChart() {
  const total = changeRequests.length;
  const diterima = changeRequests.filter((c) => c.keputusan_cab === 'Diterima').length;
  const ditunda = changeRequests.filter((c) => c.keputusan_cab === 'Ditunda').length;
  const ditolak = changeRequests.filter((c) => c.keputusan_cab === 'Ditolak').length;

  document.getElementById('statTotal').textContent = total;
  document.getElementById('statDiterima').textContent = diterima;
  document.getElementById('statDitunda').textContent = ditunda;
  document.getElementById('statDitolak').textContent = ditolak;

  const types = [
    { key: 'Corrective', label: 'Corrective (Korektif)' },
    { key: 'Adaptive', label: 'Adaptive (Adaptif)' },
    { key: 'Perfective', label: 'Perfective (Perfektif)' },
    { key: 'Preventive', label: 'Preventive (Preventif)' }
  ];

  const chartEl = document.getElementById('typeChart');
  chartEl.innerHTML = types.map((t) => {
    const count = changeRequests.filter((c) => c.jenis_perubahan === t.key).length;
    const pct = total > 0 ? Math.round((count / total) * 100) : 0;
    return `
      <div class="bar-item">
        <div class="bar-top">
          <span>${t.label}</span>
          <span>${count} CR (${pct}%)</span>
        </div>
        <div class="bar-track">
          <div class="bar-fill ${t.key.toLowerCase()}" style="width:${pct}%"></div>
        </div>
      </div>
    `;
  }).join('');
}

function getFilteredCrs() {
  const q = document.getElementById('filterSearch').value.trim().toLowerCase();
  const jenis = document.getElementById('filterJenis').value;
  const prio = document.getElementById('filterPrioritas').value;
  const cab = document.getElementById('filterCab').value;

  return changeRequests
    .filter((cr) => {
      if (q) {
        const hay = `${cr.nomor_cr} ${cr.judul_perubahan} ${cr.nama_pemohon}`.toLowerCase();
        if (!hay.includes(q)) return false;
      }
      if (jenis && cr.jenis_perubahan !== jenis) return false;
      if (prio && cr.prioritas !== prio) return false;
      if (cab && cr.keputusan_cab !== cab) return false;
      return true;
    })
    .sort((a, b) => (b.tanggal_pengajuan || '').localeCompare(a.tanggal_pengajuan || '') || b.id - a.id);
}

function renderCrTable() {
  const tbody = document.getElementById('crTableBody');
  const rows = getFilteredCrs();

  if (rows.length === 0) {
    tbody.innerHTML = `<tr><td colspan="8" class="empty-state">Belum ada data Change Request yang sesuai dengan filter.</td></tr>`;
    return;
  }

  tbody.innerHTML = rows.map((r) => `
    <tr>
      <td><strong class="code-badge">${escapeHtml(r.nomor_cr)}</strong></td>
      <td class="nowrap">${escapeHtml(formatDateId(r.tanggal_pengajuan))}</td>
      <td>
        <div class="cell-title">${escapeHtml(r.judul_perubahan)}</div>
        <div class="cell-sub">${escapeHtml(r.nama_pemohon)}</div>
      </td>
      <td><span class="badge badge-type-${r.jenis_perubahan.toLowerCase()}">${escapeHtml(r.jenis_perubahan)}</span></td>
      <td><span class="badge badge-prio-${r.prioritas.toLowerCase()}">${escapeHtml(r.prioritas)}</span></td>
      <td class="nowrap"><code>${escapeHtml(r.target_versi || '-')}</code></td>
      <td><span class="badge badge-cab-${r.keputusan_cab.toLowerCase()}">${escapeHtml(r.keputusan_cab)}</span></td>
      <td class="nowrap">
        <button type="button" class="btn btn-sm btn-outline" onclick="openPrintModal(${r.id})">Cetak</button>
        <button type="button" class="btn btn-sm btn-secondary" onclick="editCr(${r.id})">Edit</button>
        <button type="button" class="btn btn-sm btn-danger" onclick="deleteCr(${r.id})">Hapus</button>
      </td>
    </tr>
  `).join('');
}

// ----------------------------------------------------------------------------
// FORMULIR CRF (CREATE & EDIT)
// ----------------------------------------------------------------------------
function prepareNewCrForm() {
  document.getElementById('crfForm').reset();
  document.getElementById('editId').value = '';
  document.getElementById('nomor_cr').value = generateNextCrNumber();
  document.getElementById('tanggal_pengajuan').value = todayIso();
  document.getElementById('target_versi').value = 'v1.3.1';
  const radioDitunda = document.querySelector('input[name="keputusan_cab"][value="Ditunda"]');
  if (radioDitunda) radioDitunda.checked = true;
  document.getElementById('sync_maintenance').checked = true;
  document.getElementById('syncLogRow').classList.remove('hidden');
  document.getElementById('formPageTitle').textContent = 'Pengajuan Change Request Baru';
  document.getElementById('btnSubmitForm').textContent = 'Simpan Formulir CRF';
}

window.editCr = function (id) {
  const cr = changeRequests.find((c) => c.id === id);
  if (!cr) return;

  document.getElementById('editId').value = String(cr.id);
  document.getElementById('nomor_cr').value = cr.nomor_cr;
  document.getElementById('tanggal_pengajuan').value = cr.tanggal_pengajuan;
  document.getElementById('nama_pemohon').value = cr.nama_pemohon;
  document.getElementById('judul_perubahan').value = cr.judul_perubahan;
  document.getElementById('jenis_perubahan').value = cr.jenis_perubahan;
  document.getElementById('deskripsi_perubahan').value = cr.deskripsi_perubahan;
  document.getElementById('analisis_dampak').value = cr.analisis_dampak;
  document.getElementById('prioritas').value = cr.prioritas;
  document.getElementById('target_versi').value = cr.target_versi || '';
  document.getElementById('catatan_cab').value = cr.catatan_cab || '';

  const radio = document.querySelector(`input[name="keputusan_cab"][value="${cr.keputusan_cab}"]`);
  if (radio) radio.checked = true;

  document.getElementById('syncLogRow').classList.add('hidden');
  document.getElementById('formPageTitle').textContent = `Edit / Review CAB — ${cr.nomor_cr}`;
  document.getElementById('btnSubmitForm').textContent = 'Simpan Perubahan CRF';
  switchTab('form');
};

window.deleteCr = function (id) {
  const cr = changeRequests.find((c) => c.id === id);
  if (!cr) return;
  if (!confirm(`Hapus dokumen ${cr.nomor_cr} ("${cr.judul_perubahan}")?`)) return;

  changeRequests = changeRequests.filter((c) => c.id !== id);
  saveData(STORAGE_KEYS.CR, changeRequests);
  renderAll();
  showToast(`Dokumen ${cr.nomor_cr} berhasil dihapus.`, 'success');
};

function handleCrFormSubmit(e) {
  e.preventDefault();
  const editId = parseInt(document.getElementById('editId').value || '0', 10);
  const nomor_cr = document.getElementById('nomor_cr').value.trim();
  const tanggal_pengajuan = document.getElementById('tanggal_pengajuan').value;
  const nama_pemohon = document.getElementById('nama_pemohon').value.trim();
  const judul_perubahan = document.getElementById('judul_perubahan').value.trim();
  const jenis_perubahan = document.getElementById('jenis_perubahan').value;
  const deskripsi_perubahan = document.getElementById('deskripsi_perubahan').value.trim();
  const analisis_dampak = document.getElementById('analisis_dampak').value.trim();
  const prioritas = document.getElementById('prioritas').value;
  const target_versi = document.getElementById('target_versi').value.trim() || 'v1.3.0';
  const keputusanEl = document.querySelector('input[name="keputusan_cab"]:checked');
  const keputusan_cab = keputusanEl ? keputusanEl.value : 'Ditunda';
  const catatan_cab = document.getElementById('catatan_cab').value.trim();

  // Validasi nomor CR unik
  const duplicate = changeRequests.some(
    (c) => c.nomor_cr.toLowerCase() === nomor_cr.toLowerCase() && c.id !== editId
  );
  if (duplicate) {
    showToast(`Nomor CR ${nomor_cr} sudah terdaftar. Gunakan nomor yang unik.`, 'danger');
    return;
  }

  if (editId > 0) {
    const idx = changeRequests.findIndex((c) => c.id === editId);
    if (idx !== -1) {
      changeRequests[idx] = {
        ...changeRequests[idx],
        nomor_cr,
        tanggal_pengajuan,
        nama_pemohon,
        judul_perubahan,
        jenis_perubahan,
        deskripsi_perubahan,
        analisis_dampak,
        prioritas,
        keputusan_cab,
        catatan_cab,
        target_versi
      };
      saveData(STORAGE_KEYS.CR, changeRequests);
      showToast(`Change Request ${nomor_cr} berhasil diperbarui.`, 'success');
    }
  } else {
    const nextId = changeRequests.reduce((max, c) => Math.max(max, c.id), 0) + 1;
    const newCr = {
      id: nextId,
      nomor_cr,
      tanggal_pengajuan,
      nama_pemohon,
      judul_perubahan,
      jenis_perubahan,
      deskripsi_perubahan,
      analisis_dampak,
      prioritas,
      keputusan_cab,
      catatan_cab,
      target_versi
    };
    changeRequests.push(newCr);
    saveData(STORAGE_KEYS.CR, changeRequests);

    if (document.getElementById('sync_maintenance').checked && keputusan_cab === 'Diterima') {
      const nextLogId = maintenanceLogs.reduce((max, l) => Math.max(max, l.id), 0) + 1;
      maintenanceLogs.push({
        id: nextLogId,
        tanggal: tanggal_pengajuan,
        jenis: jenis_perubahan,
        deskripsi: judul_perubahan,
        pelaku: nama_pemohon.split('(')[0].trim().slice(0, 60),
        versi: target_versi,
        nomor_cr
      });
      saveData(STORAGE_KEYS.LOGS, maintenanceLogs);
    }
    showToast(`Change Request ${nomor_cr} berhasil disimpan.`, 'success');
  }

  renderAll();
  prepareNewCrForm();
  switchTab('daftar');
}

// ----------------------------------------------------------------------------
// CETAK / SIMPAN PDF DOKUMEN CRF
// ----------------------------------------------------------------------------
function buildPrintSheetHtml(cr) {
  const check = (val) => (cr.keputusan_cab === val ? '&#9745;' : '&#9744;');
  const nowStr = new Date().toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' });
  const pemohonSingkat = cr.nama_pemohon.split('(')[0].trim();

  return `
    <article class="sheet">
      <div class="doc-header">
        <div>
          <h1>Change Request Form (CRF)</h1>
          <p>
            <strong>Sistem Informasi Inventaris (SIFIN)</strong><br>
            Program Studi D3 Manajemen Informatika (PSDKU Pelalawan)<br>
            Jurusan Teknologi Informasi — Politeknik Negeri Padang
          </p>
        </div>
        <div class="doc-meta">
          <strong>${escapeHtml(cr.nomor_cr)}</strong><br>
          Target Rilis: ${escapeHtml(cr.target_versi || '-')}<br>
          Dicetak: ${escapeHtml(nowStr)}
        </div>
      </div>

      <table class="crf-table">
        <tr>
          <th>Nomor CR</th>
          <td><strong>${escapeHtml(cr.nomor_cr)}</strong></td>
        </tr>
        <tr>
          <th>Tanggal Pengajuan</th>
          <td>${escapeHtml(formatDateSlash(cr.tanggal_pengajuan))} (${escapeHtml(formatDateId(cr.tanggal_pengajuan))})</td>
        </tr>
        <tr>
          <th>Nama Pemohon</th>
          <td>${escapeHtml(cr.nama_pemohon)}</td>
        </tr>
        <tr>
          <th>Judul Perubahan</th>
          <td><strong>${escapeHtml(cr.judul_perubahan)}</strong></td>
        </tr>
        <tr>
          <th>Jenis Perubahan</th>
          <td>${escapeHtml(cr.jenis_perubahan)}</td>
        </tr>
        <tr>
          <th>Deskripsi Perubahan</th>
          <td>${escapeHtml(cr.deskripsi_perubahan).replace(/\n/g, '<br>')}</td>
        </tr>
        <tr>
          <th>Analisis Dampak</th>
          <td>${escapeHtml(cr.analisis_dampak).replace(/\n/g, '<br>')}</td>
        </tr>
        <tr>
          <th>Prioritas</th>
          <td>${escapeHtml(cr.prioritas)} &nbsp;|&nbsp; Target Versi SemVer: <code>${escapeHtml(cr.target_versi || '-')}</code></td>
        </tr>
        <tr>
          <th>Keputusan CAB</th>
          <td>
            <div class="cab-options">
              <span>${check('Diterima')} Diterima</span>
              <span>${check('Ditolak')} Ditolak</span>
              <span>${check('Ditunda')} Ditunda</span>
            </div>
          </td>
        </tr>
        <tr>
          <th>Catatan CAB</th>
          <td>${cr.catatan_cab ? escapeHtml(cr.catatan_cab).replace(/\n/g, '<br>') : '-'}</td>
        </tr>
      </table>

      <div class="signatures">
        <div>
          <div>Pemohon Perubahan,</div>
          <div class="sig-space"></div>
          <div class="sig-line">${escapeHtml(pemohonSingkat)}</div>
        </div>
        <div>
          <div>Change Advisory Board (CAB),</div>
          <div class="sig-space"></div>
          <div class="sig-line">Tim Pengembang Kelompok 3</div>
        </div>
        <div>
          <div>Mengetahui, Dosen Pembimbing</div>
          <div class="sig-space"></div>
          <div class="sig-line">Fajar Sidqi, S.Kom., M.Kom</div>
        </div>
      </div>

      <div class="print-footer">
        <span>Dokumen Resmi Pengelolaan Perubahan — SIFIN v1.3.0</span>
        <span>Pangkalan Kerinci, ${escapeHtml(formatDateId(cr.tanggal_pengajuan))}</span>
      </div>
    </article>
  `;
}

window.openPrintModal = function (id) {
  const cr = changeRequests.find((c) => c.id === id);
  if (!cr) return;
  const html = buildPrintSheetHtml(cr);
  document.getElementById('printModalTitle').textContent = `Pratinjau Dokumen CRF — ${cr.nomor_cr}`;
  document.getElementById('printSheetContainer').innerHTML = html;
  document.getElementById('printOnlyArea').innerHTML = html;
  document.getElementById('printModal').classList.remove('hidden');
};

function closePrintModal() {
  document.getElementById('printModal').classList.add('hidden');
}

// ----------------------------------------------------------------------------
// MAINTENANCE LOG & RIWAYAT VERSI
// ----------------------------------------------------------------------------
function renderMaintenanceSection() {
  // Dropdown referensi CR
  const selectCr = document.getElementById('log_cr');
  const sortedCr = [...changeRequests].sort((a, b) => b.nomor_cr.localeCompare(a.nomor_cr));
  selectCr.innerHTML = `<option value="">— Tanpa Referensi CR —</option>` + sortedCr.map((c) => {
    const shortTitle = c.judul_perubahan.length > 34 ? c.judul_perubahan.slice(0, 31) + '...' : c.judul_perubahan;
    return `<option value="${escapeHtml(c.nomor_cr)}">${escapeHtml(c.nomor_cr)} — ${escapeHtml(shortTitle)}</option>`;
  }).join('');

  // Tabel Maintenance Log
  const tbody = document.getElementById('logTableBody');
  const sortedLogs = [...maintenanceLogs].sort((a, b) => (b.tanggal || '').localeCompare(a.tanggal || '') || b.id - a.id);

  if (sortedLogs.length === 0) {
    tbody.innerHTML = `<tr><td colspan="7" class="empty-state">Belum ada catatan Maintenance Log.</td></tr>`;
  } else {
    tbody.innerHTML = sortedLogs.map((l) => `
      <tr>
        <td class="nowrap">${escapeHtml(l.tanggal)}</td>
        <td><span class="badge badge-type-${l.jenis.toLowerCase()}">${escapeHtml(l.jenis)}</span></td>
        <td>${escapeHtml(l.deskripsi)}</td>
        <td class="nowrap">${escapeHtml(l.pelaku)}</td>
        <td class="nowrap"><code>${escapeHtml(l.versi)}</code></td>
        <td class="nowrap">${l.nomor_cr ? `<code>${escapeHtml(l.nomor_cr)}</code>` : '-'}</td>
        <td>
          <button type="button" class="btn btn-sm btn-danger" onclick="deleteLog(${l.id})">Hapus</button>
        </td>
      </tr>
    `).join('');
  }

  // Tabel Riwayat Versi
  const vBody = document.getElementById('versionTableBody');
  vBody.innerHTML = VERSION_HISTORY.map((v) => `
    <tr class="${v.versi === 'v1.3.0' ? 'row-highlight' : ''}">
      <td class="nowrap"><strong class="code-badge">${escapeHtml(v.versi)}</strong></td>
      <td class="nowrap">${escapeHtml(v.jenis)}</td>
      <td class="nowrap">${escapeHtml(v.tanggal)}</td>
      <td>${escapeHtml(v.desc)}</td>
    </tr>
  `).join('');
}

function handleLogFormSubmit(e) {
  e.preventDefault();
  const nextId = maintenanceLogs.reduce((max, l) => Math.max(max, l.id), 0) + 1;
  maintenanceLogs.push({
    id: nextId,
    tanggal: document.getElementById('log_tanggal').value,
    jenis: document.getElementById('log_jenis').value,
    deskripsi: document.getElementById('log_deskripsi').value.trim(),
    pelaku: document.getElementById('log_pelaku').value.trim(),
    versi: document.getElementById('log_versi').value.trim(),
    nomor_cr: document.getElementById('log_cr').value
  });
  saveData(STORAGE_KEYS.LOGS, maintenanceLogs);
  document.getElementById('log_deskripsi').value = '';
  renderMaintenanceSection();
  showToast('Catatan baru berhasil ditambahkan ke Maintenance Log.', 'success');
}

window.deleteLog = function (id) {
  if (!confirm('Hapus catatan Maintenance Log ini?')) return;
  maintenanceLogs = maintenanceLogs.filter((l) => l.id !== id);
  saveData(STORAGE_KEYS.LOGS, maintenanceLogs);
  renderMaintenanceSection();
  showToast('Entri Maintenance Log dihapus.', 'success');
};

// ----------------------------------------------------------------------------
// DEPLOYMENT CHECKLIST INTERAKTIF
// ----------------------------------------------------------------------------
function renderChecklist() {
  const tbody = document.getElementById('checklistTableBody');
  const doneCount = deployChecklist.filter((i) => i.done).length;
  document.getElementById('checklistProgress').textContent = `${doneCount} / ${deployChecklist.length} Selesai`;

  tbody.innerHTML = deployChecklist.map((item) => `
    <tr>
      <td><strong>${item.no}</strong></td>
      <td>${escapeHtml(item.langkah)}</td>
      <td class="nowrap">${escapeHtml(item.pic)}</td>
      <td class="nowrap">
        <label class="checkbox-item">
          <input type="checkbox" ${item.done ? 'checked' : ''} onchange="toggleChecklist(${item.no})">
          <span class="badge ${item.done ? 'badge-cab-diterima' : 'badge-cab-ditunda'}">${item.done ? 'Selesai' : 'Pending'}</span>
        </label>
      </td>
    </tr>
  `).join('');
}

window.toggleChecklist = function (no) {
  const item = deployChecklist.find((i) => i.no === no);
  if (!item) return;
  item.done = !item.done;
  saveData(STORAGE_KEYS.CHECKLIST, deployChecklist);
  renderChecklist();
};

// ----------------------------------------------------------------------------
// EKSPOR CSV & RESET DATA AWAL
// ----------------------------------------------------------------------------
function exportCrsToCsv() {
  const headers = [
    'Nomor CR', 'Tanggal Pengajuan', 'Nama Pemohon', 'Judul Perubahan',
    'Jenis Perubahan', 'Deskripsi Perubahan', 'Analisis Dampak',
    'Prioritas', 'Target Versi', 'Keputusan CAB', 'Catatan CAB'
  ];
  const csvEscape = (v) => `"${String(v ?? '').replace(/"/g, '""')}"`;
  const lines = [headers.map(csvEscape).join(',')];

  changeRequests.forEach((cr) => {
    lines.push([
      cr.nomor_cr, cr.tanggal_pengajuan, cr.nama_pemohon, cr.judul_perubahan,
      cr.jenis_perubahan, cr.deskripsi_perubahan, cr.analisis_dampak,
      cr.prioritas, cr.target_versi, cr.keputusan_cab, cr.catatan_cab
    ].map(csvEscape).join(','));
  });

  const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `CRF-SIFIN-v1.3.0-${todayIso()}.csv`;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
  showToast('Daftar CRF berhasil diekspor ke file CSV.', 'success');
}

function resetAllData() {
  if (!confirm('Kembalikan seluruh data CRF, Maintenance Log, dan Checklist ke data awal SIFIN v1.3.0?')) return;
  changeRequests = JSON.parse(JSON.stringify(DEFAULT_CRS));
  maintenanceLogs = JSON.parse(JSON.stringify(DEFAULT_LOGS));
  deployChecklist = JSON.parse(JSON.stringify(DEFAULT_CHECKLIST));
  saveData(STORAGE_KEYS.CR, changeRequests);
  saveData(STORAGE_KEYS.LOGS, maintenanceLogs);
  saveData(STORAGE_KEYS.CHECKLIST, deployChecklist);
  renderAll();
  showToast('Seluruh data berhasil dikembalikan ke data awal SIFIN v1.3.0.', 'success');
}

// ----------------------------------------------------------------------------
// INISIALISASI
// ----------------------------------------------------------------------------
function renderAll() {
  renderStatsAndChart();
  renderCrTable();
  renderMaintenanceSection();
  renderChecklist();
}

document.addEventListener('DOMContentLoaded', () => {
  // Navigasi Tab
  document.querySelectorAll('.nav-link').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (btn.dataset.tab === 'form' && !document.getElementById('editId').value) {
        prepareNewCrForm();
      }
      switchTab(btn.dataset.tab);
    });
  });

  document.getElementById('btnGoNewCr').addEventListener('click', () => {
    prepareNewCrForm();
    switchTab('form');
  });

  document.getElementById('btnBackToList').addEventListener('click', () => {
    prepareNewCrForm();
    switchTab('daftar');
  });

  document.getElementById('btnCancelForm').addEventListener('click', () => {
    prepareNewCrForm();
    switchTab('daftar');
  });

  // Filter live
  ['filterSearch', 'filterJenis', 'filterPrioritas', 'filterCab'].forEach((id) => {
    const el = document.getElementById(id);
    el.addEventListener(id === 'filterSearch' ? 'input' : 'change', renderCrTable);
  });

  document.getElementById('btnResetFilter').addEventListener('click', () => {
    document.getElementById('filterSearch').value = '';
    document.getElementById('filterJenis').value = '';
    document.getElementById('filterPrioritas').value = '';
    document.getElementById('filterCab').value = '';
    renderCrTable();
  });

  // Submit Form
  document.getElementById('crfForm').addEventListener('submit', handleCrFormSubmit);
  document.getElementById('logForm').addEventListener('submit', handleLogFormSubmit);

  // Modal Cetak
  document.getElementById('btnPrintDoc').addEventListener('click', () => window.print());
  document.getElementById('btnCloseModal').addEventListener('click', closePrintModal);
  document.getElementById('printModal').addEventListener('click', (e) => {
    if (e.target.id === 'printModal') closePrintModal();
  });

  // Ekspor & Reset
  document.getElementById('btnExportCsv').addEventListener('click', exportCrsToCsv);
  document.getElementById('btnResetData').addEventListener('click', resetAllData);

  // Set default dates & render
  document.getElementById('log_tanggal').value = todayIso();
  prepareNewCrForm();
  renderAll();
});
