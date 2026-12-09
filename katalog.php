<?php
$wajib = 'siswa';
include "cek.php";

$cari   = esc($_GET['cari'] ?? '');
$filter = $_GET['status'] ?? 'semua';

$sql = "SELECT * FROM buku WHERE (judul LIKE '%$cari%' OR pengarang LIKE '%$cari%' OR kode_buku LIKE '%$cari%' OR isbn LIKE '%$cari%' OR kategori LIKE '%$cari%')";
if ($filter == 'tersedia') $sql .= " AND stok > 0";
if ($filter == 'habis')    $sql .= " AND stok <= 0";
$data = mysqli_query($koneksi, $sql . " ORDER BY judul");

$judul = "Katalog Buku";
include "header.php";
?>
<div class="card-ui p-3 p-md-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h5 fw-bold mb-0">Katalog Buku</h1>
            <small class="text-muted">Cek detail buku, stok tersedia, dan lokasi rak sebelum meminjam ke petugas</small>
        </div>
        <form method="get" class="d-flex flex-wrap gap-2">
            <input type="text" name="cari" class="form-control form-control-sm rounded-3" placeholder="Cari judul, pengarang, ISBN..." value="<?= h($cari) ?>" style="min-width:220px;">
            <select name="status" class="form-select form-select-sm rounded-3" style="width:auto">
                <option value="semua">Semua Status</option>
                <option value="tersedia" <?= $filter == 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                <option value="habis" <?= $filter == 'habis' ? 'selected' : '' ?>>Dipinjam / Habis</option>
            </select>
            <button class="btn btn-sm btn-biru px-3">Cari</button>
        </form>
    </div>

    <div class="row g-3">
        <?php if (mysqli_num_rows($data) == 0): ?>
            <div class="col-12 text-center text-muted py-4">Buku yang dicari tidak ditemukan.</div>
        <?php endif; ?>
        <?php while ($b = mysqli_fetch_assoc($data)): ?>
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="border rounded-4 p-3 h-100 d-flex flex-column bg-white">
                    <div class="mb-3"><?= cover($b, 100, 145, true) ?></div>
                    <div class="fw-bold mb-1"><?= h($b['judul']) ?></div>
                    <div class="small text-muted mb-1"><?= h($b['pengarang']) ?></div>
                    <div class="small text-muted mb-3"><i class="bi bi-geo-alt me-1"></i>Rak <?= h($b['rak']) ?> • <?= h($b['kategori']) ?></div>
                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                        <span class="badge-soft <?= $b['stok'] > 0 ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                            <?= $b['stok'] > 0 ? 'Tersedia (' . $b['stok'] . ')' : 'Dipinjam' ?>
                        </span>
                        <button type="button" class="btn btn-sm btn-link text-biru fw-semibold text-decoration-none p-0" data-bs-toggle="modal" data-bs-target="#detail<?= $b['id'] ?>">
                            Detail <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal Detail Buku -->
            <div class="modal fade" id="detail<?= $b['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow">
                        <div class="modal-header border-bottom-0 pb-0">
                            <h5 class="modal-title fw-bold">Detail Buku</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="d-flex gap-3 align-items-center mb-3">
                                <?= cover($b, 64, 86) ?>
                                <div>
                                    <h6 class="fw-bold mb-1"><?= h($b['judul']) ?></h6>
                                    <div class="small text-muted"><?= h($b['pengarang']) ?></div>
                                    <span class="badge-soft mt-1 <?= $b['stok'] > 0 ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                                        <?= $b['stok'] > 0 ? 'Tersedia ' . $b['stok'] . ' eksemplar' : 'Sedang Dipinjam' ?>
                                    </span>
                                </div>
                            </div>
                            <table class="table table-sm small">
                                <tr><td class="text-muted">Kode Buku</td><td class="fw-semibold"><?= h($b['kode_buku']) ?></td></tr>
                                <tr><td class="text-muted">ISBN</td><td><?= h($b['isbn'] ?: '-') ?></td></tr>
                                <tr><td class="text-muted">Penerbit / Tahun</td><td><?= h($b['penerbit'] ?: '-') ?> (<?= h($b['tahun'] ?: '-') ?>)</td></tr>
                                <tr><td class="text-muted">Lokasi Rak</td><td class="fw-semibold">Rak <?= h($b['rak']) ?> • <?= h($b['kategori']) ?></td></tr>
                            </table>
                            <div class="small fw-semibold mb-1">Ringkasan</div>
                            <p class="small text-muted mb-3"><?= h($b['ringkasan'] ?: 'Belum ada ringkasan buku.') ?></p>
                            <div class="alert alert-primary py-2 small mb-0 rounded-3">
                                <i class="bi bi-info-circle me-1"></i>
                                Cara meminjam: ambil buku di <strong>Rak <?= h($b['rak']) ?></strong> dengan kode <strong><?= h($b['kode_buku']) ?></strong>, lalu tunjukkan ke petugas perpustakaan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>
<?php include "footer.php"; ?>
