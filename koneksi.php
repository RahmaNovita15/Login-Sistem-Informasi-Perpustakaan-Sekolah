<?php
// koneksi.php - koneksi database & fungsi bantu (session, guard akses)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'siperpus';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Koneksi database gagal. Periksa pengaturan di koneksi.php.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Wajib login, opsional batasi role (NFR-05)
function wajib_login(array $role_diizinkan = []) {
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
    if ($role_diizinkan && !in_array($_SESSION['user']['role'], $role_diizinkan, true)) {
        http_response_code(403);
        die('Akses ditolak: Anda tidak memiliki hak akses ke halaman ini.');
    }
}
