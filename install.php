<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$error = '';

try {
    $dsnServer = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', DB_HOST, DB_PORT);
    $pdoServer = new PDO($dsnServer, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $sqlFile = __DIR__ . '/database/crf_sifin.sql';
    if (!file_exists($sqlFile)) {
        throw new RuntimeException('Berkas database/crf_sifin.sql tidak ditemukan.');
    }

    $rawSql = file_get_contents($sqlFile);
    $lines = preg_split('/\r\n|\r|\n/', (string)$rawSql);
    $cleanLines = [];
    foreach ($lines as $line) {
        if (preg_match('/^\s*--/', $line)) {
            continue;
        }
        $cleanLines[] = $line;
    }
    $cleanSql = implode("\n", $cleanLines);

    // Pisahkan pernyataan SQL secara aman (menghormati tanda kutip tunggal)
    $statements = [];
    $buffer = '';
    $inSingleQuote = false;
    $len = strlen($cleanSql);
    for ($i = 0; $i < $len; $i++) {
        $ch = $cleanSql[$i];
        if ($ch === "'" && ($i === 0 || $cleanSql[$i - 1] !== '\\')) {
            $inSingleQuote = !$inSingleQuote;
        }
        if ($ch === ';' && !$inSingleQuote) {
            $stmtSql = trim($buffer);
            if ($stmtSql !== '') {
                $statements[] = $stmtSql;
            }
            $buffer = '';
        } else {
            $buffer .= $ch;
        }
    }
    if (trim($buffer) !== '') {
        $statements[] = trim($buffer);
    }

    foreach ($statements as $stmtSql) {
        $pdoServer->exec($stmtSql);
    }

    set_flash('success', 'Database crf_sifin berhasil diinstal beserta data awal SIFIN v1.3.0!');
    header('Location: index.php');
    exit;
} catch (Throwable $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instalasi Database — CRF SIFIN</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container" style="max-width:640px;margin-top:60px;">
    <div class="card card-accent">
      <div class="card-header">
        <h2>Instalasi Database CRF SIFIN</h2>
      </div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-danger">
            <strong>Gagal menginstal database:</strong><br>
            <?= e($error) ?>
          </div>
          <p class="text-muted">Pastikan layanan MySQL pada Laragon/XAMPP aktif dan kredensial di <code>config/database.php</code> sudah sesuai.</p>
          <a href="install.php" class="btn btn-primary">Coba Lagi</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>
