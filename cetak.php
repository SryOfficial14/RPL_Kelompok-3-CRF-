<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$pdo = getDB();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT * FROM change_requests WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $id]);
$cr = $stmt->fetch();

if (!$cr) {
    set_flash('danger', 'Dokumen CRF tidak ditemukan.');
    header('Location: index.php');
    exit;
}

$check = fn(string $val) => $cr['keputusan_cab'] === $val ? '&#9745;' : '&#9744;';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cetak CRF — <?= e($cr['nomor_cr']) ?></title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #e2e8f0;
      color: #0f172a;
      margin: 0;
      padding: 24px 16px;
    }
    .toolbar {
      max-width: 820px;
      margin: 0 auto 16px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }
    .btn {
      display: inline-block;
      padding: 9px 16px;
      border-radius: 6px;
      border: 1px solid transparent;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
    }
    .btn-primary { background: #0f2942; color: #fff; }
    .btn-light { background: #fff; color: #0f2942; border-color: #cbd5e1; }
    .sheet {
      max-width: 820px;
      margin: 0 auto;
      background: #fff;
      padding: 36px 40px;
      border-top: 5px solid #eab308;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
    }
    .doc-header {
      border-bottom: 2px solid #0f2942;
      padding-bottom: 14px;
      margin-bottom: 22px;
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 16px;
    }
    .doc-header h1 {
      margin: 0 0 4px;
      font-size: 20px;
      color: #0f2942;
      text-transform: uppercase;
      letter-spacing: .3px;
    }
    .doc-header p {
      margin: 0;
      font-size: 13px;
      color: #475569;
      line-height: 1.45;
    }
    .doc-meta {
      text-align: right;
      font-size: 12.5px;
      color: #334155;
      white-space: nowrap;
    }
    .doc-meta strong {
      display: inline-block;
      background: #0f2942;
      color: #fff;
      padding: 4px 10px;
      border-radius: 4px;
      font-size: 13px;
      margin-bottom: 4px;
    }
    table.crf-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13.5px;
      line-height: 1.55;
    }
    table.crf-table th,
    table.crf-table td {
      border: 1px solid #cbd5e1;
      padding: 10px 12px;
      vertical-align: top;
      text-align: left;
    }
    table.crf-table th {
      width: 28%;
      background: #f8fafc;
      color: #0f2942;
      font-weight: 700;
    }
    .cab-options {
      display: flex;
      gap: 24px;
      font-weight: 600;
    }
    .signatures {
      margin-top: 36px;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      text-align: center;
      font-size: 13px;
    }
    .sig-space {
      height: 68px;
    }
    .sig-line {
      border-top: 1px solid #475569;
      padding-top: 5px;
      font-weight: 600;
      color: #0f2942;
    }
    .print-footer {
      margin-top: 28px;
      padding-top: 10px;
      border-top: 1px dashed #cbd5e1;
      font-size: 11.5px;
      color: #64748b;
      display: flex;
      justify-content: space-between;
    }
    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none; }
      .sheet { box-shadow: none; padding: 12px 16px; max-width: 100%; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="index.php" class="btn btn-light">&larr; Kembali ke Daftar CRF</a>
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
  </div>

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
        <strong><?= e($cr['nomor_cr']) ?></strong><br>
        Target Rilis: <?= e($cr['target_versi'] ?: '-') ?><br>
        Dicetak: <?= date('d/m/Y H:i') ?>
      </div>
    </div>

    <table class="crf-table">
      <tr>
        <th>Nomor CR</th>
        <td><strong><?= e($cr['nomor_cr']) ?></strong></td>
      </tr>
      <tr>
        <th>Tanggal Pengajuan</th>
        <td><?= e(date('m/d/Y', strtotime($cr['tanggal_pengajuan']))) ?> (<?= e(format_tanggal_id($cr['tanggal_pengajuan'])) ?>)</td>
      </tr>
      <tr>
        <th>Nama Pemohon</th>
        <td><?= e($cr['nama_pemohon']) ?></td>
      </tr>
      <tr>
        <th>Judul Perubahan</th>
        <td><strong><?= e($cr['judul_perubahan']) ?></strong></td>
      </tr>
      <tr>
        <th>Jenis Perubahan</th>
        <td><?= e($cr['jenis_perubahan']) ?></td>
      </tr>
      <tr>
        <th>Deskripsi Perubahan</th>
        <td><?= nl2br(e($cr['deskripsi_perubahan'])) ?></td>
      </tr>
      <tr>
        <th>Analisis Dampak</th>
        <td><?= nl2br(e($cr['analisis_dampak'])) ?></td>
      </tr>
      <tr>
        <th>Prioritas</th>
        <td><?= e($cr['prioritas']) ?> &nbsp;|&nbsp; Target Versi SemVer: <code><?= e($cr['target_versi'] ?: '-') ?></code></td>
      </tr>
      <tr>
        <th>Keputusan CAB</th>
        <td>
          <div class="cab-options">
            <span><?= $check('Diterima') ?> Diterima</span>
            <span><?= $check('Ditolak') ?> Ditolak</span>
            <span><?= $check('Ditunda') ?> Ditunda</span>
          </div>
        </td>
      </tr>
      <tr>
        <th>Catatan CAB</th>
        <td><?= $cr['catatan_cab'] ? nl2br(e($cr['catatan_cab'])) : '-' ?></td>
      </tr>
    </table>

    <div class="signatures">
      <div>
        <div>Pemohon Perubahan,</div>
        <div class="sig-space"></div>
        <div class="sig-line"><?= e(explode('(', $cr['nama_pemohon'])[0]) ?></div>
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
      <span>Pangkalan Kerinci, <?= e(format_tanggal_id($cr['tanggal_pengajuan'])) ?></span>
    </div>
  </article>
</body>
</html>
