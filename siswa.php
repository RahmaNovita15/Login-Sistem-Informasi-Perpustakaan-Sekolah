<?php
$wajib = 'petugas';
include "cek.php";

if (isset($_POST['hapus'])) {
    $id = (int)$_POST['hapus'];
    $ada = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM peminjaman WHERE id_siswa=$id LIMIT 1"));
    if ($ada > 0) {
        gagal('Siswa punya riwayat peminjaman, tidak bisa dihapus. Ubah status ke Terkena Sanksi bila perlu.');
    }
    $s = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT foto FROM user WHERE id=$id"));
    if ($s && $s['foto'] && is_file("uploads/" . $s['foto'])) {
        unlink("uploads/" . $s['foto']);
    }
    mysqli_query($koneksi, "DELETE FROM user WHERE id=$id AND role='siswa'");
    pesan('Data siswa berhasil dihapus', 'siswa.php');
}

$cari = esc($_GET['cari'] ?? '');
$data = mysqli_query($koneksi, "SELECT * FROM user WHERE role='siswa'
    AND (nama LIKE '%$cari%' OR username LIKE '%$cari%' OR kelas LIKE '%$cari%') ORDER BY id DESC");

$judul = "Kelola Data Siswa";
include "header.php";
?>
<div class="card-ui p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h5 fw-bold mb-0">Kelola Data Siswa</h1>
            <small class="text-muted">Daftar akun anggota perpustakaan beserta foto profil dan status keaktifan</small>
        </div>
        <form method="get" class="d-flex gap-2">
            <input type="text" name="cari" class="form-control form-control-sm rounded-3" placeholder="Cari NIS / nama / kelas..." value="<?= h($cari) ?>">
            <button class="btn btn-sm btn-outline-primary rounded-3 px-3">Cari</button>
            <a href="siswa_form.php" class="btn btn-sm btn-biru px-3 text-nowrap"><i class="bi bi-person-plus me-1"></i>Tambah Siswa</a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small text-muted">
                <tr><th>Siswa</th><th>NIS</th><th>Kelas</th><th>No. HP / WA</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) == 0): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Data siswa tidak ditemukan.</td></tr>
            <?php endif; ?>
            <?php while ($s = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?= avatar($s, 38) ?>
                            <div>
                                <div class="fw-semibold"><?= h($s['nama']) ?></div>
                                <small class="text-muted"><?= h($s['alamat'] ?: '-') ?></small>
                            </div>
                        </div>
                    </td>
                    <td class="fw-semibold"><?= h($s['username']) ?></td>
                    <td><span class="badge bg-light text-dark border"><?= h($s['kelas']) ?></span></td>
                    <td><?= h($s['no_hp'] ?: '-') ?></td>
                    <td>
                        <span class="badge-soft <?= $s['sanksi'] == 0 ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                            <?= $s['sanksi'] == 0 ? 'Aktif' : 'Terkena Sanksi' ?>
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="siswa_form.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary rounded-3"><i class="bi bi-pencil"></i> Ubah</a>
                        <form method="post" class="d-inline" onsubmit="return confirm('Yakin hapus data siswa ini?')">
                            <button name="hapus" value="<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger rounded-3"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include "footer.php"; ?>
