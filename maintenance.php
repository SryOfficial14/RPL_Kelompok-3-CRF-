<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pdo = getDB();
$logs = $pdo->query('SELECT * FROM maintenance_logs ORDER BY tanggal DESC, id DESC')->fetchAll();
$crNumbers = $pdo->query('SELECT nomor_cr, judul_perubahan FROM change_requests ORDER BY nomor_cr DESC')->fetchAll();

// Riwayat Versi SIFIN (Sesuai Tabel 2.4 Laporan RPL Kelompok 3)
$versions = [
    ['versi' => 'v1.0.0', 'jenis' => 'Major (Rilis Awal)', 'tanggal' => '2026-10-15', 'desc' => 'Rilis dasar: modul autentikasi (Login, Logout, Users), dashboard Home, serta pengelolaan data master (Barang, Kategori, Lokasi, Supplier).'],
    ['versi' => 'v1.1.0', 'jenis' => 'Minor', 'tanggal' => '2026-10-28', 'desc' => 'Penambahan modul transaksi inventaris Barang Masuk (barang_masuk) dan Barang Keluar (barang_keluar) beserta detail item.'],
    ['versi' => 'v1.2.0', 'jenis' => 'Minor', 'tanggal' => '2026-11-05', 'desc' => 'Penambahan modul Peminjaman (peminjam, peminjaman, pengembalian) serta komponen notifikasi pesan status (Flasher).'],
    ['versi' => 'v1.2.1', 'jenis' => 'Patch', 'tanggal' => '2026-11-18', 'desc' => 'Perbaikan validasi stok pada transaksi keluar/peminjaman, penerapan prepared statement PDO, serta penambahan proteksi direktori .htaccess.'],
    ['versi' => 'v1.3.0', 'jenis' => 'Minor (Saat Ini)', 'tanggal' => '2026-12-11', 'desc' => 'Penambahan fitur Lihat Laporan (lihatlaporan.php pada Barang, Kategori, Barang Masuk) serta modul Laporan terintegrasi pustaka FPDF v1.9.'],
    ['versi' => 'v2.0.0', 'jenis' => 'Major (Rencana)', 'tanggal' => 'Rencana 2027', 'desc' => 'Migrasi menyeluruh enkripsi password bcrypt pada seluruh akun pengguna dan pencatatan otomatis kartu kendali stok_mutasi.'],
];

$pageTitle = 'Maintenance Log & Riwayat Versi';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Maintenance Log &amp; Riwayat Versi (SemVer)</h1>
    <p class="text-muted">Catatan aktivitas pemeliharaan (Corrective, Adaptive, Perfective, Preventive) dan jejak rilis SIFIN.</p>
  </div>
</div>

<section class="card card-accent" style="margin-bottom:24px;">
  <div class="card-header">
    <h2>Tambah Catatan Maintenance Log</h2>
  </div>
  <div class="card-body">
    <form method="POST" action="proses.php" class="log-form-grid">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="create_log">

      <div>
        <label class="small-label">Tanggal *</label>
        <input type="date" name="tanggal" class="input-control" value="<?= date('Y-m-d') ?>" required>
      </div>
      <div>
        <label class="small-label">Jenis Pemeliharaan *</label>
        <select name="jenis" class="input-control" required>
          <option value="Corrective">Corrective</option>
          <option value="Adaptive">Adaptive</option>
          <option value="Perfective" selected>Perfective</option>
          <option value="Preventive">Preventive</option>
        </select>
      </div>
      <div>
        <label class="small-label">Pelaku *</label>
        <input type="text" name="pelaku" class="input-control" placeholder="mis. Nurma (Dev)" required>
      </div>
      <div>
        <label class="small-label">Versi SemVer *</label>
        <input type="text" name="versi" class="input-control" placeholder="mis. v1.3.0" value="v1.3.0" required>
      </div>
      <div>
        <label class="small-label">Referensi CR (Opsional)</label>
        <select name="nomor_cr" class="input-control">
          <option value="">— Tanpa Referensi CR —</option>
          <?php foreach ($crNumbers as $cr): ?>
            <option value="<?= e($cr['nomor_cr']) ?>"><?= e($cr['nomor_cr']) ?> — <?= e((strlen($cr['judul_perubahan']) > 38 ? substr($cr['judul_perubahan'], 0, 35) . '...' : $cr['judul_perubahan'])) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="log-desc-col">
        <label class="small-label">Deskripsi Aktivitas Pemeliharaan *</label>
        <input type="text" name="deskripsi" class="input-control" placeholder="Uraian perbaikan/penyesuaian/fitur yang dikerjakan..." required>
      </div>
      <div style="display:flex;align-items:flex-end;">
        <button type="submit" class="btn btn-primary" style="width:100%;">+ Simpan Log</button>
      </div>
    </form>
  </div>
</section>

<section class="card" style="margin-bottom:24px;">
  <div class="card-header">
    <h2>Catatan Pemeliharaan SIFIN (Maintenance Log)</h2>
  </div>
  <div class="card-body">
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Deskripsi Aktivitas Pemeliharaan</th>
            <th>Pelaku</th>
            <th>Versi</th>
            <th>Ref CR</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($logs as $log): ?>
            <tr>
              <td class="nowrap"><?= e($log['tanggal']) ?></td>
              <td><span class="badge badge-type-<?= strtolower($log['jenis']) ?>"><?= e($log['jenis']) ?></span></td>
              <td><?= e($log['deskripsi']) ?></td>
              <td class="nowrap"><?= e($log['pelaku']) ?></td>
              <td class="nowrap"><code><?= e($log['versi']) ?></code></td>
              <td class="nowrap"><?= $log['nomor_cr'] ? '<code>' . e($log['nomor_cr']) . '</code>' : '-' ?></td>
              <td>
                <form method="POST" action="proses.php" onsubmit="return confirm('Hapus catatan log ini?');">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="delete_log">
                  <input type="hidden" name="id" value="<?= (int)$log['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="card">
  <div class="card-header">
    <h2>Riwayat Versi Sistem Informasi Inventaris (SIFIN) — Semantic Versioning</h2>
  </div>
  <div class="card-body">
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Versi</th>
            <th>Jenis Rilis</th>
            <th>Tanggal</th>
            <th>Deskripsi Perubahan Utama</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($versions as $v): ?>
            <tr class="<?= $v['versi'] === 'v1.3.0' ? 'row-highlight' : '' ?>">
              <td class="nowrap"><strong class="code-badge"><?= e($v['versi']) ?></strong></td>
              <td class="nowrap"><?= e($v['jenis']) ?></td>
              <td class="nowrap"><?= e($v['tanggal']) ?></td>
              <td><?= e($v['desc']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
