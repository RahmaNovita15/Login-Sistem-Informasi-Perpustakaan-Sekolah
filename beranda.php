<?php
$wajib = 'siswa';
include "cek.php";

$id    = (int)$user['id'];
$hari  = date('Y-m-d');
$batas = date('Y-m-d', strtotime('+2 days'));

$jml_pinjam = jumlah("SELECT COUNT(*) c FROM peminjaman WHERE id_siswa=$id AND status='Dipinjam'");
$jml_telat  = jumlah("SELECT COUNT(*) c FROM peminjaman WHERE id_siswa=$id AND status='Dipinjam' AND tgl_jatuh_tempo < '$hari'");

$aktif = mysqli_query($koneksi, "SELECT p.*, b.judul, b.pengarang, b.kode_buku, b.cover FROM peminjaman p JOIN buku b ON p.id_buku=b.id
    WHERE p.id_siswa=$id AND p.status='Dipinjam' ORDER BY p.tgl_jatuh_tempo LIMIT 3");
$notif = mysqli_query($koneksi, "SELECT p.*, b.judul FROM peminjaman p JOIN buku b ON p.id_buku=b.id
    WHERE p.id_siswa=$id AND p.status='Dipinjam' AND p.tgl_jatuh_tempo <= '$batas' ORDER BY p.tgl_jatuh_tempo");
$populer = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY stok DESC, id ASC LIMIT 4");

$judul = "Beranda Siswa";
include "header.php";
?>
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0">Halo, <?= h($user['nama']) ?></h1>
        <p class="text-muted small mb-0"><?= tgl($hari) ?> • <?= h($user['kelas']) ?></p>
    </div>
    <a href="profil.php" class="d-md-none"><?= avatar($user, 42) ?></a>
</div>

<!-- Hero Search Banner Biru Royal Sesuai Prototype -->
<form method="get" action="katalog.php" class="hero-banner p-4 mb-4 shadow-sm">
    <div class="fw-bold fs-5 mb-1">Cari buku yang kamu butuhkan</div>
    <p class="small text-white-50 mb-3">Temukan buku pelajaran, fiksi, hingga referensi dengan cepat.</p>
    <div class="d-flex gap-2 bg-white p-1 rounded-3">
        <input type="text" name="cari" class="form-control border-0 shadow-none" placeholder="Ketik judul buku, pengarang, atau ISBN...">
        <button class="btn btn-dark px-4 rounded-3 text-nowrap fw-semibold">Cari Buku</button>
    </div>
</form>

<!-- 3 Kartu Ringkasan Sesuai Prototype -->
<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="card-ui p-3 h-100">
            <div class="small text-muted">Sedang Dipinjam</div>
            <div class="h4 fw-bold text-biru mb-0 mt-1"><?= $jml_pinjam ?> <span class="fs-6 fw-normal text-muted">buku</span></div>
        </div>
    </div>
    <div class="col-4">
        <div class="card-ui p-3 h-100">
            <div class="small text-muted">Tanggal Hari Ini</div>
            <div class="h5 fw-bold text-dark mb-0 mt-1"><?= tgl($hari) ?></div>
        </div>
    </div>
    <div class="col-4">
        <div class="card-ui p-3 h-100">
            <div class="small text-muted">Terlambat</div>
            <div class="h4 fw-bold text-danger mb-0 mt-1"><?= $jml_telat ?> <span class="fs-6 fw-normal text-muted">buku</span></div>
        </div>
    </div>
</div>

<!-- Status Peminjaman & Pengingat Pengembalian -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card-ui p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Status Peminjaman Saya</h2>
                <a href="pinjaman.php" class="small text-decoration-none fw-semibold text-biru">Lihat semua</a>
            </div>
            <?php if (mysqli_num_rows($aktif) == 0): ?>
                <p class="text-muted small mb-0">Belum ada buku yang sedang dipinjam.</p>
            <?php endif; ?>
            <div class="d-flex flex-column gap-2">
                <?php while ($p = mysqli_fetch_assoc($aktif)): ?>
                    <div class="border rounded-4 p-2 px-3 d-flex justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <?= cover($p, 38, 50) ?>
                            <div>
                                <div class="fw-bold small"><?= h($p['judul']) ?></div>
                                <div class="text-muted" style="font-size:12px;">Jatuh tempo <?= tgl($p['tgl_jatuh_tempo']) ?></div>
                            </div>
                        </div>
                        <?= badge($p) ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-ui p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Pengingat Pengembalian</h2>
                <a href="notifikasi.php" class="small text-decoration-none fw-semibold text-biru">Detail</a>
            </div>
            <?php if (mysqli_num_rows($notif) == 0): ?>
                <div class="text-center text-muted small py-4">
                    <i class="bi bi-check-circle text-success fs-3 d-block mb-1"></i>
                    Semua pinjaman aman, belum ada tenggat dekat.
                </div>
            <?php endif; ?>
            <?php while ($n = mysqli_fetch_assoc($notif)): $s = sisa_hari($n['tgl_jatuh_tempo']); ?>
                <div class="p-3 rounded-4 mb-2 <?= $s < 0 ? 'bg-danger bg-opacity-10 border border-danger border-opacity-25' : 'bg-warning bg-opacity-10 border border-warning border-opacity-25' ?>">
                    <div class="fw-bold small <?= $s < 0 ? 'text-danger' : 'text-warning-emphasis' ?>"><?= h($n['judul']) ?></div>
                    <div class="small text-muted">
                        <?= $s < 0 ? 'Terlambat ' . abs($s) . ' hari' : ($s == 0 ? 'Jatuh tempo hari ini' : "Jatuh tempo $s hari lagi") ?>
                        (<?= tgl($n['tgl_jatuh_tempo']) ?>)
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<!-- Buku Populer Sesuai Prototype -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h6 fw-bold mb-0">Buku Populer</h2>
    <a href="katalog.php" class="small text-decoration-none fw-semibold text-biru">Lihat katalog</a>
</div>
<div class="row g-3">
    <?php while ($b = mysqli_fetch_assoc($populer)): ?>
        <div class="col-6 col-md-3">
            <a href="katalog.php?cari=<?= urlencode($b['judul']) ?>" class="card-ui p-3 h-100 d-flex flex-column text-decoration-none text-dark">
                <div class="mb-2"><?= cover($b, 100, 140, true) ?></div>
                <div class="fw-bold small text-truncate"><?= h($b['judul']) ?></div>
                <div class="text-muted mb-2" style="font-size:12px;"><?= h($b['pengarang']) ?></div>
                <span class="badge-soft mt-auto align-self-start <?= $b['stok'] > 0 ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                    <?= $b['stok'] > 0 ? 'Tersedia (' . $b['stok'] . ')' : 'Dipinjam' ?>
                </span>
            </a>
        </div>
    <?php endwhile; ?>
</div>
<?php include "footer.php"; ?>
