<?php
$wajib = 'petugas';
include "cek.php";

$id    = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$siswa = null;
if ($id) {
    $siswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM user WHERE id=$id AND role='siswa'"));
}

if (isset($_POST['simpan'])) {
    $nis    = esc($_POST['username']);
    $nama   = esc($_POST['nama']);
    $kelas  = esc($_POST['kelas']);
    $hp     = esc($_POST['no_hp']);
    $alamat = esc($_POST['alamat']);
    $sanksi = (int)$_POST['sanksi'];
    $pass   = $_POST['password'];

    if (!ctype_digit($nis)) gagal('NIS hanya boleh berisi angka');
    $cek = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM user WHERE username='$nis' AND id<>$id"));
    if ($cek > 0) gagal('NIS sudah terdaftar');
    if (($id == 0 || $pass != '') && strlen($pass) < 6) gagal('Kata sandi minimal 6 karakter');

    // Upload foto profil siswa (opsional)
    $foto = $siswa['foto'] ?? '';
    if (!empty($_FILES['foto']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || $_FILES['foto']['size'] > 2097152) {
            gagal('Foto profil harus JPG/PNG/WEBP maksimal 2 MB');
        }
        if ($foto && is_file("uploads/" . $foto)) unlink("uploads/" . $foto);
        $foto = uniqid('profil_') . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
    }
    $foto = esc($foto);

    if ($id) {
        mysqli_query($koneksi, "UPDATE user SET username='$nis', nama='$nama', kelas='$kelas', no_hp='$hp', alamat='$alamat', foto='$foto', sanksi=$sanksi WHERE id=$id AND role='siswa'");
        if ($pass != '') {
            $md5 = md5($pass);
            mysqli_query($koneksi, "UPDATE user SET password='$md5' WHERE id=$id");
        }
        pesan('Data siswa berhasil diperbarui', 'siswa.php');
    } else {
        $md5 = md5($pass);
        mysqli_query($koneksi, "INSERT INTO user (username, password, nama, role, kelas, no_hp, alamat, foto, sanksi)
            VALUES ('$nis', '$md5', '$nama', 'siswa', '$kelas', '$hp', '$alamat', '$foto', $sanksi)");
        pesan('Data siswa berhasil ditambahkan', 'siswa.php');
    }
}

$aktif = 'siswa.php';
$judul = $id ? "Ubah Data Siswa" : "Tambah Siswa Baru";
include "header.php";
?>
<div class="card-ui p-4 mx-auto" style="max-width: 640px;">
    <h1 class="h5 fw-bold mb-1"><?= $judul ?></h1>
    <p class="text-muted small mb-4">Isi biodata dan foto profil akun siswa perpustakaan.</p>

    <form method="post" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="col-12 d-flex align-items-center gap-3 bg-light p-3 rounded-4 border">
            <?= avatar($siswa ?? ['nama' => 'Siswa Baru'], 60) ?>
            <div class="flex-grow-1">
                <label class="form-label small fw-semibold mb-1">Foto Profil Siswa (JPG/PNG/WEBP, maks 2 MB)</label>
                <input type="file" name="foto" accept="image/*" class="form-control form-control-sm rounded-3">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-semibold">NIS</label>
            <input type="text" name="username" class="form-control rounded-3" value="<?= h($siswa['username'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Kelas</label>
            <input type="text" name="kelas" class="form-control rounded-3" placeholder="XI IPA 2" value="<?= h($siswa['kelas'] ?? '') ?>" required>
        </div>
        <div class="col-12">
            <label class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control rounded-3" value="<?= h($siswa['nama'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
            <input type="text" name="no_hp" class="form-control rounded-3" placeholder="0812xxxxxxxx" value="<?= h($siswa['no_hp'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Status Keanggotaan</label>
            <select name="sanksi" class="form-select rounded-3">
                <option value="0" <?= ($siswa['sanksi'] ?? 0) == 0 ? 'selected' : '' ?>>Aktif (Bebas Sanksi)</option>
                <option value="1" <?= ($siswa['sanksi'] ?? 0) == 1 ? 'selected' : '' ?>>Terkena Sanksi</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label small fw-semibold">Alamat</label>
            <input type="text" name="alamat" class="form-control rounded-3" value="<?= h($siswa['alamat'] ?? '') ?>">
        </div>
        <div class="col-12">
            <label class="form-label small fw-semibold"><?= $siswa ? 'Reset Kata Sandi (kosongkan jika tidak diubah)' : 'Kata Sandi Awal' ?></label>
            <input type="password" name="password" class="form-control rounded-3 sandi" placeholder="Minimal 6 karakter" <?= $siswa ? '' : 'required' ?>>
            <div class="form-check mt-2">
                <input type="checkbox" class="form-check-input" id="lihat" onclick="lihatSandi(this)">
                <label class="form-check-label small" for="lihat">Lihat kata sandi</label>
            </div>
        </div>
        <div class="col-12 d-flex gap-2 pt-2">
            <button type="submit" name="simpan" class="btn btn-biru px-4">Simpan Data</button>
            <a href="siswa.php" class="btn btn-outline-secondary rounded-3">Batal</a>
        </div>
    </form>
</div>
<?php include "footer.php"; ?>
