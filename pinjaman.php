<?php
$wajib = 'siswa';
include "cek.php";

$id   = (int)$user['id'];
$hari = date('Y-m-d');

$jml_telat = jumlah("SELECT COUNT(*) c FROM peminjaman WHERE id_siswa=$id AND status='Dipinjam' AND tgl_jatuh_tempo < '$hari'");
$sedang    = mysqli_query($koneksi, "SELECT p.*, b.judul, b.pengarang, b.kode_buku, b.cover FROM peminjaman p JOIN buku b ON p.id_buku=b.id
    WHERE p.id_siswa=$id AND p.status='Dipinjam' ORDER BY p.tgl_jatuh_tempo ASC");
$riwayat   = mysqli_query($koneksi, "SELECT p.*, b.judul, b.pengarang, b.kode_buku, b.cover FROM peminjaman p JOIN buku b ON p.id_buku=b.id
    WHERE p.id_siswa=$id AND p.status='Dikembalikan' ORDER BY p.id DESC");

$judul = "Peminjaman Saya";
include "header.php";
?>
<h1 class="h4 fw-bold mb-3">Peminjaman Saya</h1>

<?php if ($jml_telat > 0): ?>
    <div class="alert alert-danger rounded-4 d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-octagon-fill fs-5"></i>
        <div>Ada <strong><?= $jml_telat ?> buku terlambat</strong> dikembalikan. Segera serahkan buku ke petugas perpustakaan.</div>
    </div>
<?php endif; ?>

<!-- Sedang Dipinjam -->
<div class="card-ui p-3 p-md-4 mb-4">
    <h2 class="h6 fw-bold mb-3">Sedang Dipinjam (<?= mysqli_num_rows($sedang) ?>)</h2>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr><th>Buku</th><th>Tanggal Pinjam</th><th>Batas Kembali</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($sedang) == 0): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada buku yang sedang dipinjam.</td></tr>
            <?php endif; ?>
            <?php while ($p = mysqli_fetch_assoc($sedang)): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <?= cover($p, 38, 50) ?>
                            <div>
                                <div class="fw-bold"><?= h($p['judul']) ?></div>
                                <small class="text-muted"><?= h($p['kode_buku']) ?> • <?= h($p['pengarang']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?= tgl($p['tgl_pinjam']) ?></td>
                    <td class="fw-semibold"><?= tgl($p['tgl_jatuh_tempo']) ?></td>
                    <td><?= badge($p) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Riwayat Peminjaman -->
<div class="card-ui p-3 p-md-4">
    <h2 class="h6 fw-bold mb-3">Riwayat Peminjaman</h2>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr><th>Buku</th><th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($riwayat) == 0): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada riwayat pengembalian buku.</td></tr>
            <?php endif; ?>
            <?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <?= cover($r, 38, 50) ?>
                            <div>
                                <div class="fw-semibold"><?= h($r['judul']) ?></div>
                                <small class="text-muted"><?= h($r['kode_buku']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?= tgl($r['tgl_pinjam']) ?></td>
                    <td><?= tgl($r['tgl_kembali']) ?></td>
                    <td><?= badge($r) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "footer.php"; ?>
