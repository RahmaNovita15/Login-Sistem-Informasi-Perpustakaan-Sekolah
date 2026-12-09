<?php
$wajib = 'petugas';
include "cek.php";

if (isset($_POST['hapus'])) {
    $id = (int)$_POST['hapus'];
    $ada = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM peminjaman WHERE id_buku=$id LIMIT 1"));
    if ($ada > 0) {
        gagal('Buku tidak bisa dihapus karena memiliki riwayat peminjaman');
    }
    $b = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT cover FROM buku WHERE id=$id"));
    if ($b && $b['cover'] && is_file("uploads/" . $b['cover'])) {
        unlink("uploads/" . $b['cover']);
    }
    mysqli_query($koneksi, "DELETE FROM buku WHERE id=$id");
    pesan('Data buku berhasil dihapus', 'buku.php');
}

$cari = esc($_GET['cari'] ?? '');
$data = mysqli_query($koneksi, "SELECT * FROM buku
    WHERE judul LIKE '%$cari%' OR pengarang LIKE '%$cari%' OR kode_buku LIKE '%$cari%' OR isbn LIKE '%$cari%'
    ORDER BY id DESC");

$judul = "Kelola Data Buku";
include "header.php";
?>
<div class="card-ui p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h5 fw-bold mb-0">Kelola Data Buku</h1>
            <small class="text-muted">Manajemen koleksi buku, lokasi rak, dan ketersediaan stok</small>
        </div>
        <form method="get" class="d-flex gap-2">
            <input type="text" name="cari" class="form-control form-control-sm rounded-3" placeholder="Cari judul / kode..." value="<?= h($cari) ?>">
            <button class="btn btn-sm btn-outline-primary rounded-3 px-3">Cari</button>
            <a href="buku_form.php" class="btn btn-sm btn-biru px-3 text-nowrap"><i class="bi bi-plus-lg me-1"></i>Tambah Buku</a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr><th>Buku</th><th>Kode / ISBN</th><th>Kategori</th><th>Rak</th><th>Stok</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) == 0): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Data buku tidak ditemukan.</td></tr>
            <?php endif; ?>
            <?php while ($b = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <?= cover($b, 42, 54) ?>
                            <div>
                                <div class="fw-bold"><?= h($b['judul']) ?></div>
                                <small class="text-muted"><?= h($b['pengarang']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold small"><?= h($b['kode_buku']) ?></div>
                        <small class="text-muted"><?= h($b['isbn'] ?: '-') ?></small>
                    </td>
                    <td><span class="badge bg-light text-dark border"><?= h($b['kategori']) ?></span></td>
                    <td class="fw-semibold"><?= h($b['rak']) ?></td>
                    <td class="fw-bold"><?= $b['stok'] ?></td>
                    <td>
                        <span class="badge-soft <?= $b['stok'] > 0 ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                            <?= $b['stok'] > 0 ? 'Tersedia' : 'Habis / Dipinjam' ?>
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="buku_form.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary rounded-3"><i class="bi bi-pencil"></i> Ubah</a>
                        <form method="post" class="d-inline" onsubmit="return confirm('Yakin hapus buku ini?')">
                            <button name="hapus" value="<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger rounded-3"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "footer.php"; ?>
