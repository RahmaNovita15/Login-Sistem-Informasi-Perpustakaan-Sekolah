<?php
$wajib = 'petugas';
include "cek.php";

$id   = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$buku = null;
if ($id) {
    $buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM buku WHERE id=$id"));
}

if (isset($_POST['simpan'])) {
    $kode      = esc($_POST['kode_buku']);
    $isbn      = esc($_POST['isbn']);
    $judul_b   = esc($_POST['judul']);
    $pengarang = esc($_POST['pengarang']);
    $penerbit  = esc($_POST['penerbit']);
    $tahun     = (int)$_POST['tahun'];
    $kategori  = esc($_POST['kategori']);
    $rak       = esc($_POST['rak']);
    $stok      = (int)$_POST['stok'];
    $ringkasan = esc($_POST['ringkasan']);

    if ($stok < 0) gagal('Stok tidak boleh negatif');
    $cek = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM buku WHERE kode_buku='$kode' AND id<>$id"));
    if ($cek > 0) gagal('Kode buku sudah dipakai');

    $cover = $buku['cover'] ?? '';
    if (!empty($_FILES['cover']['name'])) {
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || $_FILES['cover']['size'] > 2097152) {
            gagal('Cover harus JPG/PNG/WEBP maksimal 2 MB');
        }
        if ($cover && is_file("uploads/" . $cover)) unlink("uploads/" . $cover);
        $cover = uniqid('cover_') . '.' . $ext;
        move_uploaded_file($_FILES['cover']['tmp_name'], "uploads/" . $cover);
    }
    $cover = esc($cover);

    if ($id) {
        mysqli_query($koneksi, "UPDATE buku SET kode_buku='$kode', isbn='$isbn', judul='$judul_b', pengarang='$pengarang',
            penerbit='$penerbit', tahun=$tahun, kategori='$kategori', rak='$rak', stok=$stok, ringkasan='$ringkasan', cover='$cover' WHERE id=$id");
        pesan('Data buku berhasil diperbarui', 'buku.php');
    } else {
        mysqli_query($koneksi, "INSERT INTO buku (kode_buku, isbn, judul, pengarang, penerbit, tahun, kategori, rak, stok, ringkasan, cover)
            VALUES ('$kode', '$isbn', '$judul_b', '$pengarang', '$penerbit', $tahun, '$kategori', '$rak', $stok, '$ringkasan', '$cover')");
        pesan('Data buku berhasil ditambahkan', 'buku.php');
    }
}

$aktif = 'buku.php';
$judul = $id ? "Ubah Data Buku" : "Tambah Buku Baru";
include "header.php";
?>
<div class="card-ui p-4 mx-auto" style="max-width: 720px;">
    <h1 class="h5 fw-bold mb-1"><?= $judul ?></h1>
    <p class="text-muted small mb-4">Lengkapi informasi detail buku perpustakaan.</p>

    <form method="post" enctype="multipart/form-data" class="row g-3">
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Kode Buku</label>
            <input type="text" name="kode_buku" class="form-control rounded-3" placeholder="BK-0007" value="<?= h($buku['kode_buku'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-semibold">ISBN</label>
            <input type="text" name="isbn" class="form-control rounded-3" placeholder="978-xxx-xxx-xx-x" value="<?= h($buku['isbn'] ?? '') ?>">
        </div>
        <div class="col-12">
            <label class="form-label small fw-semibold">Judul Buku</label>
            <input type="text" name="judul" class="form-control rounded-3" value="<?= h($buku['judul'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Pengarang</label>
            <input type="text" name="pengarang" class="form-control rounded-3" value="<?= h($buku['pengarang'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Penerbit</label>
            <input type="text" name="penerbit" class="form-control rounded-3" value="<?= h($buku['penerbit'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Tahun Terbit</label>
            <input type="number" name="tahun" class="form-control rounded-3" value="<?= h($buku['tahun'] ?? date('Y')) ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Kategori</label>
            <select name="kategori" class="form-select rounded-3">
                <?php foreach (['Fiksi', 'Nonfiksi', 'Pelajaran', 'Pengembangan Diri', 'Referensi', 'Umum'] as $k): ?>
                    <option <?= ($buku['kategori'] ?? '') == $k ? 'selected' : '' ?>><?= $k ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Lokasi Rak</label>
            <input type="text" name="rak" class="form-control rounded-3" placeholder="A-1" value="<?= h($buku['rak'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Jumlah Stok</label>
            <input type="number" name="stok" min="0" class="form-control rounded-3" value="<?= h($buku['stok'] ?? 1) ?>" required>
        </div>
        <div class="col-12">
            <label class="form-label small fw-semibold">Cover Buku (JPG/PNG/WEBP, maks 2 MB)</label>
            <div class="d-flex align-items-center gap-3">
                <?php if ($buku) echo cover($buku, 46, 60); ?>
                <input type="file" name="cover" accept="image/*" class="form-control rounded-3">
            </div>
        </div>
        <div class="col-12">
            <label class="form-label small fw-semibold">Ringkasan / Sinopsis</label>
            <textarea name="ringkasan" rows="3" class="form-control rounded-3"><?= h($buku['ringkasan'] ?? '') ?></textarea>
        </div>
        <div class="col-12 d-flex gap-2 pt-2">
            <button type="submit" name="simpan" class="btn btn-biru px-4">Simpan Data</button>
            <a href="buku.php" class="btn btn-outline-secondary rounded-3">Batal</a>
        </div>
    </form>
</div>
<?php include "footer.php"; ?>
