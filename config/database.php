<?php
declare(strict_types=1);

/**
 * Konfigurasi Koneksi Database PDO (MySQL)
 * Sistem CRF & Pemeliharaan SIFIN v1.3.0
 * Sesuaikan DB_USER / DB_PASS jika Laragon/XAMPP Anda menggunakan password.
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'crf_sifin');
define('DB_USER', 'root');
define('DB_PASS', '');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        $isUnknownDb = str_contains($e->getMessage(), 'Unknown database') || (int)$e->getCode() === 1049;
        http_response_code(500);
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Setup Database CRF SIFIN</title>';
        echo '<style>body{font-family:Segoe UI,Arial,sans-serif;background:#f4f6f9;color:#1e293b;padding:40px 20px;margin:0}';
        echo '.box{max-width:640px;margin:0 auto;background:#fff;border-top:4px solid #eab308;border-radius:10px;padding:28px;box-shadow:0 4px 16px rgba(0,0,0,.08)}';
        echo 'h2{margin-top:0;color:#0f2942}code{background:#f1f5f9;padding:2px 6px;border-radius:4px}';
        echo '.btn{display:inline-block;margin-top:14px;background:#0f2942;color:#fff;text-decoration:none;padding:10px 18px;border-radius:6px;font-weight:600}</style></head><body>';
        echo '<div class="box"><h2>Database <code>' . htmlspecialchars(DB_NAME) . '</code> Belum Siap</h2>';
        if ($isUnknownDb) {
            echo '<p>Database <strong>' . htmlspecialchars(DB_NAME) . '</strong> belum dibuat di MySQL localhost Anda.</p>';
            echo '<p>Klik tombol di bawah untuk membuat database, tabel, dan mengisi data awal SIFIN v1.3.0 secara otomatis:</p>';
            echo '<a class="btn" href="install.php">Install Database Otomatis Sekarang</a>';
        } else {
            echo '<p>Gagal terhubung ke MySQL. Pastikan layanan <strong>MySQL</strong> di Laragon / XAMPP sudah aktif, lalu periksa konfigurasi pada <code>config/database.php</code>.</p>';
            echo '<p style="color:#b91c1c;font-size:13px;">Detail: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        echo '</div></body></html>';
        exit;
    }
}

/**
 * Helper escape output HTML (anti-XSS)
 */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * CSRF Token Helpers
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash Message Helpers
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Generate nomor CR berikutnya secara otomatis, misal CR-2026-006
 */
function generate_next_cr_number(PDO $pdo): string
{
    $year = date('Y');
    $prefix = "CR-{$year}-";
    $stmt = $pdo->prepare("SELECT nomor_cr FROM change_requests WHERE nomor_cr LIKE :prefix ORDER BY nomor_cr DESC LIMIT 1");
    $stmt->execute(['prefix' => $prefix . '%']);
    $last = $stmt->fetchColumn();

    if ($last && preg_match('/CR-\d{4}-(\d+)/', (string)$last, $matches)) {
        $nextNum = (int)$matches[1] + 1;
    } else {
        $nextNum = 1;
    }

    return sprintf('%s%03d', $prefix, $nextNum);
}

/**
 * Format tanggal Indonesia (YYYY-MM-DD -> DD Bulan YYYY)
 */
function format_tanggal_id(?string $date): string
{
    if (!$date) {
        return '-';
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $ts = strtotime($date);
    if ($ts === false) {
        return $date;
    }
    return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}
