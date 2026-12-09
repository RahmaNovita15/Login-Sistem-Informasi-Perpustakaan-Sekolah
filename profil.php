<?php
include "cek.php";

$id = (int)$user['id'];

// Ambil data terbaru dari database
$profil = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM user WHERE id=$id"));
$_SESSION['user'] = $profil;
unset($_SESSION['user']['password']);
$user = $_SESSION['user'];

// Upload / Ganti Foto Profil (Petugas & Siswa)
if (isset($_POST['simpan_foto'])) {
    if (empty($_FILES['foto']['name'])) {
        gagal('Pilih file foto terlebih dahulu');
    }
    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || $_FILES['foto']['size'] > 2097152) {
        gagal('Foto profil harus berformat JPG/PNG/WEBP dan maksimal 2 MB');
    }
    if (!empty($profil['foto']) && is_file("uploads/" . $profil['foto'])) {
        unlink("uploads/" . $profil['foto']);
    }
    $nama_file = uniqid('profil_') . '.' . $ext;
    move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $nama_file);

    $foto_esc = esc($nama_file);
    mysqli_query($koneksi, "UPDATE user SET foto='$foto_esc' WHERE id=$id");
    $_SESSION['user']['foto'] = $nama_file;
    pesan('Foto profil berhasil diperbarui', 'profil.php');
}

// Hapus Foto Profil
if (isset($_POST['hapus_foto'])) {
    if (!empty($profil['foto']) && is_file("uploads/" . $profil['foto'])) {
        unlink("uploads/" . $profil['foto']);
    }
    mysqli_query($koneksi, "UPDATE user SET foto=NULL WHERE id=$id");
    $_SESSION['user']['foto'] = null;
    pesan('Foto profil dihapus', 'profil.php');
}

// Ubah Kata Sandi
if (isset($_POST['ganti_sandi'])) {
    if (md5($_POST['lama']) != $profil['password']) {
        gagal('Kata sandi lama salah');
    }
    if (strlen($_POST['baru']) < 6) {
        gagal('Kata sandi baru minimal 6 karakter');
    }
    if ($_POST['baru'] != $_POST['ulang']) {
        gagal('Konfirmasi kata sandi tidak sama');
    }
    $baru = md5($_POST['baru']);
    mysqli_query($koneksi, "UPDATE user SET password='$baru' WHERE id=$id");
    pesan('Kata sandi berhasil diubah', 'profil.php');
}

$judul = "Profil Pengguna";
include "header.php";
?>
<div class="row g-4">
    <!-- Kolom Kiri: Kartu Profil + Foto Profil -->
    <div class="col-lg-6">
        <div class="card-ui p-4">
            <div class="text-center pb-3 mb-3 border-bottom">
                <div class="mb-3 d-inline-block position-relative">
                    <?= avatar($user, 96) ?>
                </div>
                <h1 class="h5 fw-bold mb-1"><?= h($user['nama']) ?></h1>
                <span class="badge-soft <?= ($user['sanksi'] ?? 0) == 0 ? 'badge-soft-success' : 'badge-soft-danger' ?>">
                    <?= $role == 'petugas' ? 'Petugas Perpustakaan' : (($user['sanksi'] ?? 0) == 0 ? 'Siswa Aktif' : 'Terkena Sanksi') ?>
                </span>

                <!-- Form Upload Foto Profil -->
                <form method="post" enctype="multipart/form-data" class="mt-3 pt-3 border-top text-start">
                    <label class="form-label small fw-semibold">Ganti Foto Profil (JPG/PNG/WEBP, maks 2 MB)</label>
                    <div class="d-flex gap-2">
                        <input type="file" name="foto" accept="image/*" class="form-control form-control-sm rounded-3" required>
                        <button type="submit" name="simpan_foto" class="btn btn-sm btn-biru px-3 text-nowrap">Upload</button>
                    </div>
                </form>
                <?php if (!empty($user['foto'])): ?>
                    <form method="post" class="mt-2 text-start">
                        <button type="submit" name="hapus_foto" class="btn btn-link btn-sm text-danger p-0 text-decoration-none">
                            <i class="bi bi-trash me-1"></i>Hapus foto profil
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <h2 class="h6 fw-bold mb-3">Informasi Akun</h2>
            <table class="table table-sm small mb-0">
                <tr><td class="text-muted py-2">Nama Lengkap</td><td class="fw-semibold text-end py-2"><?= h($user['nama']) ?></td></tr>
                <tr><td class="text-muted py-2"><?= $role == 'petugas' ? 'NIP / Username' : 'NIS' ?></td><td class="fw-semibold text-end py-2"><?= h($user['username']) ?></td></tr>
                <?php if ($role == 'siswa'): ?>
                    <tr><td class="text-muted py-2">Kelas</td><td class="fw-semibold text-end py-2"><?= h($user['kelas']) ?></td></tr>
                <?php endif; ?>
                <tr><td class="text-muted py-2">No. HP / WhatsApp</td><td class="fw-semibold text-end py-2"><?= h($user['no_hp'] ?: '-') ?></td></tr>
                <tr><td class="text-muted py-2">Instansi</td><td class="fw-semibold text-end py-2">SMA Negeri 1 Lemong</td></tr>
            </table>
        </div>
    </div>

    <!-- Kolom Kanan: Ubah Kata Sandi & Keluar -->
    <div class="col-lg-6">
        <div class="card-ui p-4 mb-3">
            <h2 class="h6 fw-bold mb-1">Ubah Kata Sandi</h2>
            <p class="text-muted small mb-3">Gunakan minimal 6 karakter kombinasi huruf dan angka.</p>
            <form method="post">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Kata Sandi Lama</label>
                    <input type="password" name="lama" class="form-control rounded-3 sandi" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                    <input type="password" name="baru" class="form-control rounded-3 sandi" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Ulangi Kata Sandi Baru</label>
                    <input type="password" name="ulang" class="form-control rounded-3 sandi" required>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="lihat" onclick="lihatSandi(this)">
                    <label class="form-check-label small" for="lihat">Lihat kata sandi</label>
                </div>
                <button name="ganti_sandi" class="btn btn-biru w-100">Simpan Kata Sandi</button>
            </form>
        </div>

        <a href="logout.php" class="btn btn-outline-danger w-100 py-2 rounded-3 fw-semibold bg-white">
            <i class="bi bi-box-arrow-left me-1"></i>Keluar dari Akun
        </a>
    </div>
</div>
<?php include "footer.php"; ?>
