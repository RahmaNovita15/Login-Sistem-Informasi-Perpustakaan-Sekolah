<?php
$wajib = 'petugas';
include "cek.php";

$hari = date('Y-m-d');
$jml_buku     = jumlah("SELECT COUNT(*) c FROM buku");
$jml_dipinjam = jumlah("SELECT COUNT(*) c FROM peminjaman WHERE status='Dipinjam'");
$jml_telat    = jumlah("SELECT COUNT(*) c FROM peminjaman WHERE status='Dipinjam' AND tgl_jatuh_tempo < '$hari'");
$jml_kembali  = jumlah("SELECT COUNT(*) c FROM peminjaman WHERE tgl_kembali = '$hari'");

$belum = mysqli_query($koneksi, "SELECT p.*, u.nama, u.username AS nis, u.foto, b.judul
    FROM peminjaman p JOIN user u ON p.id_siswa=u.id JOIN buku b ON p.id_buku=b.id
    WHERE p.status='Dipinjam' ORDER BY p.tgl_jatuh_tempo LIMIT 6");

$judul = "Dashboard Petugas";
include "header.php";
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Dashboard Petugas</h1>
        <p class="text-muted small mb-0">Ringkasan sirkulasi perpustakaan hari ini, <?= tgl($hari) ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="pinjam.php" class="btn btn-biru px-3"><i class="bi bi-plus-circle me-1"></i>Catat Peminjaman</a>
        <a href="kembali.php" class="btn btn-outline-primary bg-white px-3" style="border-radius:10px; font-weight:600;"><i class="bi bi-arrow-return-left me-1"></i>Catat Pengembalian</a>
    </div>
</div>

<!-- 4 Kartu Statistik Sesuai Prototype -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card-ui p-3 d-flex justify-content-between align-items-center">
            <div>
                <div class="small text-muted mb-1">Total Judul Buku</div>
                <div class="h3 fw-bold mb-0"><?= $jml_buku ?></div>
            </div>
            <span class="rounded-3 bg-biru-soft p-3"><i class="bi bi-book fs-4"></i></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-ui p-3 d-flex justify-content-between align-items-center">
            <div>
                <div class="small text-muted mb-1">Sedang Dipinjam</div>
                <div class="h3 fw-bold text-biru mb-0"><?= $jml_dipinjam ?></div>
            </div>
            <span class="rounded-3 p-3" style="background:#e0e7ff; color:#4338ca;"><i class="bi bi-journal-arrow-up fs-4"></i></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-ui p-3 d-flex justify-content-between align-items-center">
            <div>
                <div class="small text-muted mb-1">Terlambat</div>
                <div class="h3 fw-bold text-danger mb-0"><?= $jml_telat ?></div>
            </div>
            <span class="rounded-3 p-3" style="background:#fee2e2; color:#dc2626;"><i class="bi bi-exclamation-triangle fs-4"></i></span>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-ui p-3 d-flex justify-content-between align-items-center">
            <div>
                <div class="small text-muted mb-1">Kembali Hari Ini</div>
                <div class="h3 fw-bold text-success mb-0"><?= $jml_kembali ?></div>
            </div>
            <span class="rounded-3 p-3" style="background:#dcfce7; color:#16a34a;"><i class="bi bi-check2-circle fs-4"></i></span>
        </div>
    </div>
</div>

<!-- Tabel Buku Belum Dikembalikan -->
<div class="card-ui p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Buku Belum Dikembalikan</h2>
        <a href="kembali.php" class="small text-decoration-none fw-semibold text-biru">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr><th>Nama Siswa</th><th>Judul Buku</th><th>Jatuh Tempo</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($belum) == 0): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Semua buku sudah dikembalikan.</td></tr>
            <?php endif; ?>
            <?php while ($t = mysqli_fetch_assoc($belum)): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?= avatar($t, 36) ?>
                            <div>
                                <div class="fw-semibold"><?= h($t['nama']) ?></div>
                                <small class="text-muted">NIS: <?= h($t['nis']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td class="fw-medium"><?= h($t['judul']) ?></td>
                    <td><?= tgl($t['tgl_jatuh_tempo']) ?></td>
                    <td><?= badge($t) ?></td>
                    <td class="text-end">
                        <a href="kembali.php" class="btn btn-sm btn-outline-primary rounded-3">Proses</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "footer.php"; ?>
