<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

$koneksi = mysqli_connect("localhost", "root", "", "siperpus");
if (!$koneksi) {
    die("Database tidak terhubung");
}

// Kode rahasia untuk daftar akun petugas
define('KODE_PETUGAS', 'PERPUS2026');

function h($s) { return htmlspecialchars((string)$s); }
function esc($s) { global $koneksi; return mysqli_real_escape_string($koneksi, trim($s)); }

function jumlah($sql) {
    global $koneksi;
    $r = mysqli_fetch_assoc(mysqli_query($koneksi, $sql));
    return (int)($r['c'] ?? 0);
}

function pesan($teks, $url) {
    echo "<script>alert(" . json_encode($teks) . "); window.location='$url';</script>";
    exit;
}
function gagal($teks) {
    echo "<script>alert(" . json_encode($teks) . "); history.back();</script>";
    exit;
}

function tgl($d) {
    if (!$d) return '-';
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($d);
    return date('d', $t) . ' ' . $bulan[(int)date('m', $t)] . ' ' . date('Y', $t);
}
function sisa_hari($tempo) {
    return (int)round((strtotime($tempo) - strtotime(date('Y-m-d'))) / 86400);
}

// Badge status peminjaman ala prototype
function badge($p) {
    if ($p['status'] == 'Dikembalikan') {
        return '<span class="badge-soft badge-soft-success">Dikembalikan</span>';
    }
    $s = sisa_hari($p['tgl_jatuh_tempo']);
    if ($s < 0)  return '<span class="badge-soft badge-soft-danger">Terlambat ' . abs($s) . ' hari</span>';
    if ($s <= 2) return '<span class="badge-soft badge-soft-warning">' . ($s == 0 ? 'Jatuh tempo hari ini' : "Segera Jatuh Tempo ($s hari)") . '</span>';
    return '<span class="badge-soft badge-soft-primary">Aktif</span>';
}

// Cover buku berwarna-warni ala prototype jika belum upload gambar
function cover($b, $w = 46, $h = 60, $besar = false) {
    if (!empty($b['cover']) && is_file("uploads/" . $b['cover'])) {
        return '<img src="uploads/' . h($b['cover']) . '" width="' . $w . '" height="' . $h . '" class="rounded-3 shadow-sm flex-shrink-0" style="object-fit:cover" alt="cover">';
    }
    $warna = ['#f59e0b', '#2563eb', '#10b981', '#ec4899', '#8b5cf6', '#ef4444', '#0ea5e9', '#14b8a6'];
    $bg = $warna[abs(crc32($b['kode_buku'] ?? $b['judul'])) % count($warna)];
    $judul = h($b['judul'] ?? 'Buku');
    if ($besar) {
        return '<div class="rounded-4 d-flex flex-column justify-content-between p-3 text-white shadow-sm" style="background:' . $bg . '; min-height:150px;">'
             . '<span class="badge bg-white bg-opacity-25 text-white align-self-start" style="font-size:11px;">' . h($b['kode_buku'] ?? '') . '</span>'
             . '<div class="fw-bold" style="font-size:15px; line-height:1.25;">' . $judul . '</div>'
             . '<div class="opacity-75" style="font-size:11px;">' . h($b['pengarang'] ?? '') . '</div>'
             . '</div>';
    }
    $kata = explode(' ', trim($b['judul'] ?? 'BK'));
    $singkat = mb_substr($kata[0], 0, 7);
    return '<div class="rounded-3 d-flex flex-column justify-content-center align-items-center text-white text-center p-1 flex-shrink-0 shadow-sm" style="width:' . $w . 'px; height:' . $h . 'px; background:' . $bg . '; font-size:9px; font-weight:700; line-height:1.1;">'
         . '<i class="bi bi-book mb-1" style="font-size:13px;"></i><span>' . h($singkat) . '</span></div>';
}

// Avatar / Foto Profil petugas & siswa
function avatar($u, $size = 40) {
    if (!empty($u['foto']) && is_file("uploads/" . $u['foto'])) {
        return '<img src="uploads/' . h($u['foto']) . '" width="' . $size . '" height="' . $size . '" class="rounded-circle object-fit-cover border border-2 border-white shadow-sm flex-shrink-0" alt="Profil">';
    }
    $nama = trim($u['nama'] ?? 'U');
    $bagian = preg_split('/\s+/', $nama);
    $inisial = strtoupper(mb_substr($bagian[0], 0, 1) . (isset($bagian[1]) ? mb_substr($bagian[1], 0, 1) : ''));
    $fs = max(12, (int)($size * 0.38));
    return '<div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0 shadow-sm" '
         . 'style="width:' . $size . 'px; height:' . $size . 'px; background:#e0e7ff; color:#1d4ed8; font-size:' . $fs . 'px;">'
         . h($inisial) . '</div>';
}
