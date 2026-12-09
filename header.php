<?php
$hal = $aktif ?? basename($_SERVER['PHP_SELF']);
$batas_notif = date('Y-m-d', strtotime('+2 days'));
$beranda_url = ($role == 'petugas') ? 'dashboard.php' : 'beranda.php';
$sub_profil  = ($role == 'petugas') ? 'Petugas' : ($user['kelas'] ?? 'Siswa');

if ($role == 'petugas') {
    $jml_notif = jumlah("SELECT COUNT(*) c FROM peminjaman WHERE status='Dipinjam' AND tgl_jatuh_tempo <= '$batas_notif'");
    $menu = [
        'dashboard.php'  => ['Dashboard', 'bi-grid-1x2'],
        'pinjam.php'     => ['Pinjam', 'bi-journal-plus'],
        'kembali.php'    => ['Kembali', 'bi-journal-check'],
        'buku.php'       => ['Data Buku', 'bi-book'],
        'siswa.php'      => ['Data Siswa', 'bi-people'],
        'riwayat.php'    => ['Riwayat', 'bi-clock-history'],
        'notifikasi.php' => ['Notifikasi', 'bi-bell'],
        'profil.php'     => ['Profil Saya', 'bi-person-circle'],
    ];
} else {
    $uid = (int)$user['id'];
    $jml_notif = jumlah("SELECT COUNT(*) c FROM peminjaman WHERE id_siswa=$uid AND status='Dipinjam' AND tgl_jatuh_tempo <= '$batas_notif'");
    $menu = [
        'beranda.php'    => ['Beranda', 'bi-house-door'],
        'katalog.php'    => ['Katalog Buku', 'bi-book'],
        'pinjaman.php'   => ['Peminjaman Saya', 'bi-journal-bookmark'],
        'notifikasi.php' => ['Notifikasi', 'bi-bell'],
        'profil.php'     => ['Profil Saya', 'bi-person-circle'],
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($judul ?? 'SIPERPUS') ?> | SIPERPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --biru: #2563eb;
            --biru-gelap: #1d4ed8;
            --latar: #f4f7fe;
            --garis: #e5eaf5;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--latar);
            color: #1e293b;
            min-height: 100vh;
        }
        .card-ui {
            background: #fff;
            border: 1px solid var(--garis);
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
        }
        .btn-biru {
            background-color: var(--biru);
            border-color: var(--biru);
            color: #fff;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-biru:hover {
            background-color: var(--biru-gelap);
            border-color: var(--biru-gelap);
            color: #fff;
        }
        .text-biru { color: var(--biru) !important; }
        .bg-biru-soft { background-color: #eff6ff; color: var(--biru); }

        .badge-soft { padding: 5px 11px; border-radius: 999px; font-size: 11px; font-weight: 600; display: inline-block; }
        .badge-soft-success { background: #dcfce7; color: #15803d; }
        .badge-soft-danger  { background: #fee2e2; color: #b91c1c; }
        .badge-soft-warning { background: #fef3c7; color: #b45309; }
        .badge-soft-primary { background: #dbeafe; color: #1d4ed8; }

        .topbar-nav .nav-link {
            color: #64748b;
            font-weight: 600;
            font-size: 13.5px;
            padding: 8px 11px;
            border-radius: 10px;
            white-space: nowrap;
        }
        .topbar-nav .nav-link:hover,
        .topbar-nav .nav-link.active {
            color: var(--biru);
            background: #eff6ff;
        }

        .hero-banner {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border-radius: 18px;
            color: #fff;
        }
        .table > :not(caption) > * > * { padding: 12px 14px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white border-bottom topbar-nav sticky-top">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-biru" href="<?= $beranda_url ?>">
            <span class="rounded-3 bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                <i class="bi bi-book-half"></i>
            </span>
            <span>SIPERPUS</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav mx-auto gap-1 my-2 my-lg-0 flex-wrap justify-content-center">
                <?php foreach ($menu as $file => [$label, $ikon]): ?>
                    <li class="nav-item">
                        <a class="nav-link d-inline-flex align-items-center gap-1 <?= $hal == $file ? 'active' : '' ?>" href="<?= $file ?>">
                            <i class="bi <?= $ikon ?>"></i>
                            <span><?= $label ?></span>
                            <?php if ($file == 'notifikasi.php' && $jml_notif > 0): ?>
                                <span class="badge rounded-pill bg-danger ms-1"><?= $jml_notif ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <a href="profil.php" class="d-flex align-items-center gap-2 text-decoration-none text-dark bg-light border rounded-pill py-1 ps-1 pe-3">
                    <?= avatar($user, 32) ?>
                    <div class="lh-1 text-start">
                        <div class="fw-semibold text-truncate" style="font-size:13px;max-width:150px;"><?= h($user['nama']) ?></div>
                        <small class="text-muted" style="font-size:11px;"><?= h($sub_profil) ?></small>
                    </div>
                </a>
                <a href="logout.php" class="btn btn-sm btn-outline-danger rounded-3" title="Keluar Akun">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">