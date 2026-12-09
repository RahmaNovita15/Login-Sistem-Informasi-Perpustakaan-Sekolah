<?php
// Pakai di awal halaman. Isi $wajib = 'petugas' atau 'siswa' sebelum include
include "koneksi.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
$role = $user['role'];

if (isset($wajib) && $wajib != $role) {
    header("Location: index.php");
    exit;
}
