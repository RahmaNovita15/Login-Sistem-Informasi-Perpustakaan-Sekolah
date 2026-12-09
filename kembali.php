<?php
$wajib = 'petugas';
include "cek.php";

if (isset($_POST['kembalikan'])) {
    $id   = (int)$_POST['kembalikan'];
    $hari = date('Y-m-d');
    $trx  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id=$id AND status='Dipinjam'"));
    if ($trx) {
        mysqli_query($koneksi, "UPDATE peminjaman SET status='Dikembalikan', tgl_kembali='$hari' WHERE id=$id");
        mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id=" . $trx['id_buku']);
    }
    pesan('Buku berhasil dikembalikan dan stok diperbarui', 'kembali.php');
}

$cari = esc($_GET['cari'] ?? '');
$data = mysqli_query($koneksi, "SELECT p.*, u.nama, u.username AS nis, u.foto, b.judul, b.kode_buku
    FROM peminjaman p JOIN user u ON p.id_siswa=u.id JOIN buku b ON p.id_buku=b.id
    WHERE p.status='Dipinjam' AND (u.nama LIKE '%$cari%' OR u.username LIKE '%$cari%' OR b.judul LIKE '%$cari%' OR b.kode_buku LIKE '%$cari%')
    ORDER BY p.tgl_jatuh_tempo");

$judul = "Catat Pengembalian";
include "header.php";
?>
<div class="card-ui p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h5 fw-bold mb-0">Catat Pengembalian Buku</h1>
            <small class="text-muted">Daftar buku yang sedang dipinjam dan siap diproses pengembaliannya</small>
        </div>
        <form method="get" class="d-flex gap-2">
            <input type="text" name="cari" class="form-control form-control-sm rounded-3" placeholder="Cari NIS / siswa / buku..." value="<?= h($cari) ?>">
            <button class="btn btn-sm btn-biru px-3">Cari</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr><th>Kode</th><th>Siswa</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) == 0): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi peminjaman aktif.</td></tr>
            <?php endif; ?>
            <?php while ($t = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td class="small fw-semibold text-muted"><?= h($t['kode_transaksi']) ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?= avatar($t, 34) ?>
                            <div>
                                <div class="fw-semibold"><?= h($t['nama']) ?></div>
                                <small class="text-muted">NIS: <?= h($t['nis']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="fw-semibold"><?= h($t['judul']) ?></div>
                        <small class="text-muted"><?= h($t['kode_buku']) ?></small>
                    </td>
                    <td><?= tgl($t['tgl_pinjam']) ?></td>
                    <td><?= tgl($t['tgl_jatuh_tempo']) ?></td>
                    <td><?= badge($t) ?></td>
                    <td class="text-end">
                        <form method="post" onsubmit="return confirm('Konfirmasi pengembalian buku ini?')">
                            <button name="kembalikan" value="<?= $t['id'] ?>" class="btn btn-sm btn-biru text-nowrap">
                                <i class="bi bi-check2-circle me-1"></i>Kembalikan
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "footer.php"; ?>
