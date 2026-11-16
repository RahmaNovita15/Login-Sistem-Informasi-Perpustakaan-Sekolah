<?php
require 'koneksi.php';
wajib_login();

$u = $_SESSION['user'];

// Menu
$menu = [
    'petugas' => [
        'Kelola Data Siswa',
        'Kelola Data Buku',
        'Pencarian Buku & Siswa',
        'Catat Peminjaman',
        'Catat Pengembalian',
        'Buku Belum Dikembalikan',
        'Riwayat Transaksi',
    ],
    'siswa' => [
        'Cari Buku',
        'Ketersediaan Buku',
        'Buku yang Sedang Dipinjam',
        'Riwayat Peminjaman',
        'Batas Waktu & Pengingat Pengembalian',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | SIPERPUS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topbar">
        <strong>SIPERPUS</strong>
        <span>
            <?= e($u['nama']) ?> (<?= e(ucfirst($u['role'])) ?>)
            &nbsp;|&nbsp; <a href="logout.php">Keluar</a>
        </span>
    </header>

    <main class="container">
        <h2>Dashboard <?= $u['role'] === 'petugas' ? 'Petugas Perpustakaan' : 'Siswa' ?></h2>
        <p>Selamat datang, <strong><?= e($u['nama']) ?></strong>.</p>

        <div class="grid">
            <?php foreach ($menu[$u['role']] as $item): ?>
                <div class="tile"><?= e($item) ?></div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
