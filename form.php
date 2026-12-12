<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pdo = getDB();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = false;

$data = [
    'id'                  => 0,
    'nomor_cr'            => generate_next_cr_number($pdo),
    'tanggal_pengajuan'   => date('Y-m-d'),
    'nama_pemohon'        => '',
    'judul_perubahan'     => '',
    'jenis_perubahan'     => '',
    'deskripsi_perubahan' => '',
    'analisis_dampak'     => '',
    'prioritas'           => '',
    'keputusan_cab'       => 'Ditunda',
    'catatan_cab'         => '',
    'target_versi'        => 'v1.3.1',
];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM change_requests WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $found = $stmt->fetch();
    if (!$found) {
        set_flash('danger', 'Data Change Request tidak ditemukan.');
        header('Location: index.php');
        exit;
    }
    $data = $found;
    $isEdit = true;
}

$pageTitle = $isEdit ? 'Edit & Review CAB — ' . $data['nomor_cr'] : 'Formulir Permintaan Perubahan (CRF)';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <div>
    <h1><?= $isEdit ? 'Edit / Review Change Request' : 'Pengajuan Change Request Baru' ?></h1>
    <p class="text-muted">Struktur formulir sesuai standar RPL Pertemuan 14 (Slide 10 &amp; Bab IV.4.2 Laporan Kelompok 3).</p>
  </div>
  <a href="index.php" class="btn btn-light">&larr; Kembali ke Daftar</a>
</div>

<section class="card card-accent crf-card">
  <div class="card-header crf-header">
    <h2>Formulir Permintaan Perubahan</h2>
    <span class="crf-subtitle">Sistem Informasi Inventaris (SIFIN)</span>
  </div>
  <div class="card-body">
    <form method="POST" action="proses.php" class="crf-form">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="<?= $isEdit ? 'update_cr' : 'create_cr' ?>">
      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">
      <?php endif; ?>

      <div class="form-row">
        <label for="nomor_cr" class="form-label">Nomor CR <span class="req">*</span></label>
        <div class="form-field">
          <input type="text" id="nomor_cr" name="nomor_cr" class="input-control" value="<?= e($data['nomor_cr']) ?>" placeholder="CR-2026-XXX" required>
        </div>
      </div>

      <div class="form-row">
        <label for="tanggal_pengajuan" class="form-label">Tanggal Pengajuan <span class="req">*</span></label>
        <div class="form-field">
          <input type="date" id="tanggal_pengajuan" name="tanggal_pengajuan" class="input-control" value="<?= e($data['tanggal_pengajuan']) ?>" required>
        </div>
      </div>

      <div class="form-row">
        <label for="nama_pemohon" class="form-label">Nama Pemohon <span class="req">*</span></label>
        <div class="form-field">
          <input type="text" id="nama_pemohon" name="nama_pemohon" class="input-control" value="<?= e($data['nama_pemohon']) ?>" placeholder="Nama &amp; unit kerja (mis. Nurma Riska Alivia — Tim Pengembang SIFIN)" required>
        </div>
      </div>

      <div class="form-row">
        <label for="judul_perubahan" class="form-label">Judul Perubahan <span class="req">*</span></label>
        <div class="form-field">
          <input type="text" id="judul_perubahan" name="judul_perubahan" class="input-control" value="<?= e($data['judul_perubahan']) ?>" placeholder="Ringkasan singkat perubahan" required>
        </div>
      </div>

      <div class="form-row">
        <label for="jenis_perubahan" class="form-label">Jenis Perubahan <span class="req">*</span></label>
        <div class="form-field">
          <select id="jenis_perubahan" name="jenis_perubahan" class="input-control" required>
            <option value="">— Pilih jenis —</option>
            <option value="Corrective" <?= $data['jenis_perubahan'] === 'Corrective' ? 'selected' : '' ?>>Corrective (Korektif — Perbaikan bug/kesalahan)</option>
            <option value="Adaptive" <?= $data['jenis_perubahan'] === 'Adaptive' ? 'selected' : '' ?>>Adaptive (Adaptif — Penyesuaian lingkungan teknis)</option>
            <option value="Perfective" <?= $data['jenis_perubahan'] === 'Perfective' ? 'selected' : '' ?>>Perfective (Perfektif — Penambahan/peningkatan fitur)</option>
            <option value="Preventive" <?= $data['jenis_perubahan'] === 'Preventive' ? 'selected' : '' ?>>Preventive (Preventif — Pencegahan risiko/keamanan)</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <label for="deskripsi_perubahan" class="form-label">Deskripsi Perubahan <span class="req">*</span></label>
        <div class="form-field">
          <textarea id="deskripsi_perubahan" name="deskripsi_perubahan" rows="4" class="input-control" placeholder="Apa yang ingin diubah dan mengapa..." required><?= e($data['deskripsi_perubahan']) ?></textarea>
        </div>
      </div>

      <div class="form-row">
        <label for="analisis_dampak" class="form-label">Analisis Dampak <span class="req">*</span></label>
        <div class="form-field">
          <textarea id="analisis_dampak" name="analisis_dampak" rows="5" class="input-control" placeholder="Dampak teknis, biaya, waktu, risiko..." required><?= e($data['analisis_dampak']) ?></textarea>
          <div class="field-hint">Tip: Uraikan dampak teknis (controller/model/DB), estimasi waktu &amp; biaya, serta mitigasi risiko.</div>
        </div>
      </div>

      <div class="form-row">
        <label for="prioritas" class="form-label">Prioritas <span class="req">*</span></label>
        <div class="form-field form-grid-2">
          <select id="prioritas" name="prioritas" class="input-control" required>
            <option value="">— Pilih prioritas —</option>
            <?php foreach (['Rendah', 'Sedang', 'Tinggi', 'Kritis'] as $prio): ?>
              <option value="<?= $prio ?>" <?= $data['prioritas'] === $prio ? 'selected' : '' ?>><?= $prio ?></option>
            <?php endforeach; ?>
          </select>
          <input type="text" name="target_versi" class="input-control" value="<?= e($data['target_versi']) ?>" placeholder="Target SemVer (mis. v1.3.1 / v2.0.0)">
        </div>
      </div>

      <div class="form-row">
        <span class="form-label">Keputusan CAB <span class="req">*</span></span>
        <div class="form-field radio-group">
          <?php foreach (['Diterima', 'Ditolak', 'Ditunda'] as $cab): ?>
            <label class="radio-item">
              <input type="radio" name="keputusan_cab" value="<?= $cab ?>" <?= $data['keputusan_cab'] === $cab ? 'checked' : '' ?> required>
              <span><?= $cab ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="form-row">
        <label for="catatan_cab" class="form-label">Catatan CAB</label>
        <div class="form-field">
          <textarea id="catatan_cab" name="catatan_cab" rows="3" class="input-control" placeholder="Alasan keputusan..."><?= e($data['catatan_cab']) ?></textarea>
        </div>
      </div>

      <?php if (!$isEdit): ?>
        <div class="form-row">
          <span class="form-label">Integrasi Log</span>
          <div class="form-field">
            <label class="checkbox-item">
              <input type="checkbox" name="sync_maintenance" value="1">
              <span>Catat otomatis ke <strong>Maintenance Log</strong> apabila Keputusan CAB adalah <strong>Diterima</strong></span>
            </label>
          </div>
        </div>
      <?php endif; ?>

      <div class="form-actions">
        <a href="index.php" class="btn btn-light">Batal</a>
        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan CRF' : 'Simpan Formulir CRF' ?></button>
      </div>
    </form>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
