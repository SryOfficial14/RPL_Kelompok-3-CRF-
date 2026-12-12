<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('danger', 'Sesi keamanan (CSRF token) tidak valid. Silakan coba lagi.');
    header('Location: index.php');
    exit;
}

$pdo = getDB();
$action = (string)($_POST['action'] ?? '');

$allowedJenis     = ['Corrective', 'Adaptive', 'Perfective', 'Preventive'];
$allowedPrioritas = ['Rendah', 'Sedang', 'Tinggi', 'Kritis'];
$allowedCab       = ['Diterima', 'Ditolak', 'Ditunda'];

try {
    if ($action === 'create_cr' || $action === 'update_cr') {
        $id                  = (int)($_POST['id'] ?? 0);
        $nomor_cr            = trim((string)($_POST['nomor_cr'] ?? ''));
        $tanggal_pengajuan   = trim((string)($_POST['tanggal_pengajuan'] ?? ''));
        $nama_pemohon        = trim((string)($_POST['nama_pemohon'] ?? ''));
        $judul_perubahan     = trim((string)($_POST['judul_perubahan'] ?? ''));
        $jenis_perubahan     = trim((string)($_POST['jenis_perubahan'] ?? ''));
        $deskripsi_perubahan = trim((string)($_POST['deskripsi_perubahan'] ?? ''));
        $analisis_dampak     = trim((string)($_POST['analisis_dampak'] ?? ''));
        $prioritas           = trim((string)($_POST['prioritas'] ?? ''));
        $keputusan_cab       = trim((string)($_POST['keputusan_cab'] ?? 'Ditunda'));
        $catatan_cab         = trim((string)($_POST['catatan_cab'] ?? ''));
        $target_versi        = trim((string)($_POST['target_versi'] ?? 'v1.3.0'));

        if (
            $nomor_cr === '' || $tanggal_pengajuan === '' || $nama_pemohon === '' ||
            $judul_perubahan === '' || $deskripsi_perubahan === '' || $analisis_dampak === '' ||
            !in_array($jenis_perubahan, $allowedJenis, true) ||
            !in_array($prioritas, $allowedPrioritas, true) ||
            !in_array($keputusan_cab, $allowedCab, true)
        ) {
            set_flash('danger', 'Mohon lengkapi seluruh kolom wajib pada Formulir CRF.');
            header('Location: ' . ($action === 'update_cr' ? "form.php?id={$id}" : 'form.php'));
            exit;
        }

        if ($action === 'create_cr') {
            $stmt = $pdo->prepare("
                INSERT INTO change_requests
                    (nomor_cr, tanggal_pengajuan, nama_pemohon, judul_perubahan, jenis_perubahan,
                     deskripsi_perubahan, analisis_dampak, prioritas, keputusan_cab, catatan_cab, target_versi)
                VALUES
                    (:nomor_cr, :tanggal_pengajuan, :nama_pemohon, :judul_perubahan, :jenis_perubahan,
                     :deskripsi_perubahan, :analisis_dampak, :prioritas, :keputusan_cab, :catatan_cab, :target_versi)
            ");
            $stmt->execute([
                'nomor_cr'            => $nomor_cr,
                'tanggal_pengajuan'   => $tanggal_pengajuan,
                'nama_pemohon'        => $nama_pemohon,
                'judul_perubahan'     => $judul_perubahan,
                'jenis_perubahan'     => $jenis_perubahan,
                'deskripsi_perubahan' => $deskripsi_perubahan,
                'analisis_dampak'     => $analisis_dampak,
                'prioritas'           => $prioritas,
                'keputusan_cab'       => $keputusan_cab,
                'catatan_cab'         => $catatan_cab,
                'target_versi'        => $target_versi !== '' ? $target_versi : 'v1.3.0',
            ]);

            if (!empty($_POST['sync_maintenance']) && $keputusan_cab === 'Diterima') {
                $stmtLog = $pdo->prepare("
                    INSERT INTO maintenance_logs (tanggal, jenis, deskripsi, pelaku, versi, nomor_cr)
                    VALUES (:tanggal, :jenis, :deskripsi, :pelaku, :versi, :nomor_cr)
                ");
                $stmtLog->execute([
                    'tanggal'   => $tanggal_pengajuan,
                    'jenis'     => $jenis_perubahan,
                    'deskripsi' => $judul_perubahan,
                    'pelaku'    => (function_exists('mb_substr') ? mb_substr($nama_pemohon, 0, 100) : substr($nama_pemohon, 0, 100)),
                    'versi'     => $target_versi !== '' ? $target_versi : 'v1.3.0',
                    'nomor_cr'  => $nomor_cr,
                ]);
            }

            set_flash('success', "Change Request {$nomor_cr} berhasil disimpan.");
            header('Location: index.php');
            exit;
        }

        // Update CR
        $stmt = $pdo->prepare("
            UPDATE change_requests SET
                nomor_cr = :nomor_cr,
                tanggal_pengajuan = :tanggal_pengajuan,
                nama_pemohon = :nama_pemohon,
                judul_perubahan = :judul_perubahan,
                jenis_perubahan = :jenis_perubahan,
                deskripsi_perubahan = :deskripsi_perubahan,
                analisis_dampak = :analisis_dampak,
                prioritas = :prioritas,
                keputusan_cab = :keputusan_cab,
                catatan_cab = :catatan_cab,
                target_versi = :target_versi
            WHERE id = :id
        ");
        $stmt->execute([
            'id'                  => $id,
            'nomor_cr'            => $nomor_cr,
            'tanggal_pengajuan'   => $tanggal_pengajuan,
            'nama_pemohon'        => $nama_pemohon,
            'judul_perubahan'     => $judul_perubahan,
            'jenis_perubahan'     => $jenis_perubahan,
            'deskripsi_perubahan' => $deskripsi_perubahan,
            'analisis_dampak'     => $analisis_dampak,
            'prioritas'           => $prioritas,
            'keputusan_cab'       => $keputusan_cab,
            'catatan_cab'         => $catatan_cab,
            'target_versi'        => $target_versi !== '' ? $target_versi : 'v1.3.0',
        ]);

        set_flash('success', "Change Request {$nomor_cr} berhasil diperbarui.");
        header('Location: index.php');
        exit;
    }

    if ($action === 'delete_cr') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM change_requests WHERE id = :id');
        $stmt->execute(['id' => $id]);
        set_flash('success', 'Data Change Request berhasil dihapus.');
        header('Location: index.php');
        exit;
    }

    if ($action === 'create_log') {
        $tanggal   = trim((string)($_POST['tanggal'] ?? ''));
        $jenis     = trim((string)($_POST['jenis'] ?? ''));
        $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
        $pelaku    = trim((string)($_POST['pelaku'] ?? ''));
        $versi     = trim((string)($_POST['versi'] ?? ''));
        $nomor_cr  = trim((string)($_POST['nomor_cr'] ?? ''));

        if ($tanggal === '' || $deskripsi === '' || $pelaku === '' || $versi === '' || !in_array($jenis, $allowedJenis, true)) {
            set_flash('danger', 'Lengkapi seluruh kolom Maintenance Log.');
            header('Location: maintenance.php');
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO maintenance_logs (tanggal, jenis, deskripsi, pelaku, versi, nomor_cr)
            VALUES (:tanggal, :jenis, :deskripsi, :pelaku, :versi, :nomor_cr)
        ");
        $stmt->execute([
            'tanggal'   => $tanggal,
            'jenis'     => $jenis,
            'deskripsi' => $deskripsi,
            'pelaku'    => $pelaku,
            'versi'     => $versi,
            'nomor_cr'  => $nomor_cr !== '' ? $nomor_cr : null,
        ]);

        set_flash('success', 'Catatan pemeliharaan baru berhasil ditambahkan ke Maintenance Log.');
        header('Location: maintenance.php');
        exit;
    }

    if ($action === 'delete_log') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM maintenance_logs WHERE id = :id');
        $stmt->execute(['id' => $id]);
        set_flash('success', 'Entri Maintenance Log berhasil dihapus.');
        header('Location: maintenance.php');
        exit;
    }

    header('Location: index.php');
    exit;
} catch (PDOException $e) {
    if ((string)$e->getCode() === '23000') {
        set_flash('danger', 'Nomor CR sudah terdaftar. Gunakan Nomor CR yang unik.');
    } else {
        set_flash('danger', 'Terjadi kesalahan database: ' . $e->getMessage());
    }
    header('Location: index.php');
    exit;
}
