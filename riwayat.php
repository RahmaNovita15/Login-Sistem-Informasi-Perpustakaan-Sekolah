<?php
$wajib = 'petugas';
include "cek.php";

$hari   = date('Y-m-d');
$filter = $_GET['status'] ?? 'semua';

$sql = "SELECT p.*, u.nama, u.username AS nis, u.foto, b.judul
    FROM peminjaman p JOIN user u ON p.id_siswa=u.id JOIN buku b ON p.id_buku=b.id";
if ($filter == 'dipinjam')     $sql .= " WHERE p.status='Dipinjam'";
if ($filter == 'terlambat')    $sql .= " WHERE p.status='Dipinjam' AND p.tgl_jatuh_tempo < '$hari'";
if ($filter == 'dikembalikan') $sql .= " WHERE p.status='Dikembalikan'";
$data = mysqli_query($koneksi, $sql . " ORDER BY p.id DESC");

$judul = "Riwayat Transaksi";
include "header.php";
?>
<div class="card-ui p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h5 fw-bold mb-0">Riwayat Transaksi</h1>
            <small class="text-muted">Seluruh catatan peminjaman dan pengembalian buku</small>
        </div>
        <form method="get">
            <select name="status" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
                <option value="semua" <?= $filter == 'semua' ? 'selected' : '' ?>>Semua Status</option>
                <option value="dipinjam" <?= $filter == 'dipinjam' ? 'selected' : '' ?>>Sedang Dipinjam</option>
                <option value="terlambat" <?= $filter == 'terlambat' ? 'selected' : '' ?>>Terlambat</option>
                <option value="dikembalikan" <?= $filter == 'dikembalikan' ? 'selected' : '' ?>>Sudah Dikembalikan</option>
            </select>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr><th>Kode</th><th>Siswa</th><th>Judul Buku</th><th>Pinjam</th><th>Jatuh Tempo</th><th>Kembali</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) == 0): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data transaksi.</td></tr>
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
                    <td class="fw-medium"><?= h($t['judul']) ?></td>
                    <td><?= tgl($t['tgl_pinjam']) ?></td>
                    <td><?= tgl($t['tgl_jatuh_tempo']) ?></td>
                    <td><?= tgl($t['tgl_kembali']) ?></td>
                    <td><?= badge($t) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "footer.php"; ?>
