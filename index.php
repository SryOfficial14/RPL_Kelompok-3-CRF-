<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pdo = getDB();

// Filter & Pencarian
$q         = trim((string)($_GET['q'] ?? ''));
$jenis     = trim((string)($_GET['jenis'] ?? ''));
$keputusan = trim((string)($_GET['keputusan'] ?? ''));
$prioritas = trim((string)($_GET['prioritas'] ?? ''));

$where = [];
$params = [];

if ($q !== '') {
    $where[] = '(nomor_cr LIKE :q1 OR judul_perubahan LIKE :q2 OR nama_pemohon LIKE :q3)';
    $like = '%' . $q . '%';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
}
if (in_array($jenis, ['Corrective', 'Adaptive', 'Perfective', 'Preventive'], true)) {
    $where[] = 'jenis_perubahan = :jenis';
    $params['jenis'] = $jenis;
}
if (in_array($keputusan, ['Diterima', 'Ditolak', 'Ditunda'], true)) {
    $where[] = 'keputusan_cab = :keputusan';
    $params['keputusan'] = $keputusan;
}
if (in_array($prioritas, ['Rendah', 'Sedang', 'Tinggi', 'Kritis'], true)) {
    $where[] = 'prioritas = :prioritas';
    $params['prioritas'] = $prioritas;
}

$sql = 'SELECT * FROM change_requests';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY tanggal_pengajuan DESC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Statistik Ringkas
$stats = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN keputusan_cab = 'Diterima' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN keputusan_cab = 'Ditunda' THEN 1 ELSE 0 END) AS ditunda,
        SUM(CASE WHEN keputusan_cab = 'Ditolak' THEN 1 ELSE 0 END) AS ditolak
    FROM change_requests
")->fetch();

$pageTitle = 'Daftar Change Request';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-head">
  <div>
    <h1>Daftar Change Request Form (CRF)</h1>
    <p class="text-muted">Pengelolaan permintaan perubahan resmi setelah baseline pada Sistem Informasi Inventaris (SIFIN) v1.3.0.</p>
  </div>
  <a href="form.php" class="btn btn-primary">+ Buat Permintaan Perubahan</a>
</div>

<section class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Total Pengajuan CR</div>
    <div class="stat-value"><?= (int)($stats['total'] ?? 0) ?></div>
    <div class="stat-hint">Seluruh riwayat perubahan SIFIN</div>
  </div>
  <div class="stat-card stat-success">
    <div class="stat-label">Disetujui CAB (Diterima)</div>
    <div class="stat-value"><?= (int)($stats['diterima'] ?? 0) ?></div>
    <div class="stat-hint">Masuk implementasi &amp; rilis</div>
  </div>
  <div class="stat-card stat-warning">
    <div class="stat-label">Ditunda CAB</div>
    <div class="stat-value"><?= (int)($stats['ditunda'] ?? 0) ?></div>
    <div class="stat-hint">Dijadwalkan ke rilis mendatang</div>
  </div>
  <div class="stat-card stat-danger">
    <div class="stat-label">Ditolak CAB</div>
    <div class="stat-value"><?= (int)($stats['ditolak'] ?? 0) ?></div>
    <div class="stat-hint">Tidak memenuhi kelayakan</div>
  </div>
</section>

<section class="card">
  <div class="card-body">
    <form method="GET" action="index.php" class="filter-bar">
      <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari Nomor CR, judul, atau pemohon..." class="input-control">
      <select name="jenis" class="input-control">
        <option value="">— Semua Jenis Perubahan —</option>
        <?php foreach (['Corrective', 'Adaptive', 'Perfective', 'Preventive'] as $opt): ?>
          <option value="<?= $opt ?>" <?= $jenis === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
      <select name="prioritas" class="input-control">
        <option value="">— Semua Prioritas —</option>
        <?php foreach (['Kritis', 'Tinggi', 'Sedang', 'Rendah'] as $opt): ?>
          <option value="<?= $opt ?>" <?= $prioritas === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
      <select name="keputusan" class="input-control">
        <option value="">— Semua Keputusan CAB —</option>
        <?php foreach (['Diterima', 'Ditunda', 'Ditolak'] as $opt): ?>
          <option value="<?= $opt ?>" <?= $keputusan === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-secondary">Filter</button>
      <?php if ($q !== '' || $jenis !== '' || $keputusan !== '' || $prioritas !== ''): ?>
        <a href="index.php" class="btn btn-light">Reset</a>
      <?php endif; ?>
    </form>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Nomor CR</th>
            <th>Tanggal</th>
            <th>Judul Perubahan &amp; Pemohon</th>
            <th>Jenis</th>
            <th>Prioritas</th>
            <th>Target Versi</th>
            <th>Keputusan CAB</th>
            <th style="width:190px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr>
              <td colspan="8" class="empty-state">Belum ada data Change Request yang sesuai dengan filter.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><strong class="code-badge"><?= e($r['nomor_cr']) ?></strong></td>
                <td class="nowrap"><?= e(format_tanggal_id($r['tanggal_pengajuan'])) ?></td>
                <td>
                  <div class="cell-title"><?= e($r['judul_perubahan']) ?></div>
                  <div class="cell-sub"><?= e($r['nama_pemohon']) ?></div>
                </td>
                <td><span class="badge badge-type-<?= strtolower($r['jenis_perubahan']) ?>"><?= e($r['jenis_perubahan']) ?></span></td>
                <td><span class="badge badge-prio-<?= strtolower($r['prioritas']) ?>"><?= e($r['prioritas']) ?></span></td>
                <td class="nowrap"><code><?= e($r['target_versi'] ?: '-') ?></code></td>
                <td><span class="badge badge-cab-<?= strtolower($r['keputusan_cab']) ?>"><?= e($r['keputusan_cab']) ?></span></td>
                <td class="nowrap">
                  <a href="cetak.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline" target="_blank" title="Lihat &amp; Cetak Formulir CRF">Cetak</a>
                  <a href="form.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-secondary" title="Edit / Review CAB">Edit</a>
                  <form method="POST" action="proses.php" style="display:inline;" onsubmit="return confirm('Hapus dokumen <?= e($r['nomor_cr']) ?>?');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete_cr">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<section class="workflow-box">
  <div class="workflow-title">Alur Pengelolaan Permintaan Perubahan (Change Request Management — Bab IV)</div>
  <div class="workflow-steps">
    <div class="wf-step"><span>1</span> Pengajuan CRF</div>
    <div class="wf-arrow">&rarr;</div>
    <div class="wf-step"><span>2</span> Analisis Dampak</div>
    <div class="wf-arrow">&rarr;</div>
    <div class="wf-step"><span>3</span> Persetujuan CAB</div>
    <div class="wf-arrow">&rarr;</div>
    <div class="wf-step"><span>4</span> Implementasi &amp; Uji</div>
    <div class="wf-arrow">&rarr;</div>
    <div class="wf-step"><span>5</span> Pelepasan (SemVer)</div>
    <div class="wf-arrow">&rarr;</div>
    <div class="wf-step"><span>6</span> Penutupan &amp; Log</div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
