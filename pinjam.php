<?php
$wajib = 'petugas';
include "cek.php";

$hari  = date('Y-m-d');
$tempo = date('Y-m-d', strtotime('+7 days'));

if (isset($_POST['simpan'])) {
    $id_siswa = (int)$_POST['id_siswa'];
    $id_buku  = (int)$_POST['id_buku'];

    $siswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM user WHERE id=$id_siswa AND role='siswa'"));
    $buku  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM buku WHERE id=$id_buku"));

    if (!$siswa || !$buku) gagal('Pilih siswa dan buku terlebih dahulu');
    if ($siswa['sanksi'] == 1) gagal('Gagal: siswa sedang terkena sanksi peminjaman!');
    if ($buku['stok'] <= 0) gagal('Gagal: stok buku habis!');

    $sudah = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM peminjaman WHERE id_siswa=$id_siswa AND id_buku=$id_buku AND status='Dipinjam'"));
    if ($sudah > 0) gagal('Siswa sedang meminjam judul buku yang sama');

    $kode = "TRX-" . date("YmdHis");
    mysqli_query($koneksi, "INSERT INTO peminjaman (kode_transaksi, id_siswa, id_buku, tgl_pinjam, tgl_jatuh_tempo, status)
        VALUES ('$kode', $id_siswa, $id_buku, '$hari', '$tempo', 'Dipinjam')");
    mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id=$id_buku");
    pesan('Transaksi peminjaman berhasil dicatat', 'pinjam.php');
}

$daftar_siswa = mysqli_query($koneksi, "SELECT id, username, nama, kelas, sanksi FROM user WHERE role='siswa' ORDER BY nama");
$daftar_buku  = mysqli_query($koneksi, "SELECT id, kode_buku, judul, rak, stok FROM buku WHERE stok > 0 ORDER BY judul");

$judul = "Catat Peminjaman";
include "header.php";
?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-ui p-4">
            <h1 class="h5 fw-bold mb-1">Catat Peminjaman Buku</h1>
            <p class="text-muted small mb-4">Pilih data siswa peminjam dan buku yang tersedia di rak.</p>

            <form method="post" class="row g-3">
                <div class="col-12">
                    <label class="form-label small fw-semibold">Pilih Siswa (NIS)</label>
                    <select name="id_siswa" class="form-select rounded-3" required>
                        <option value="">-- Cari / Pilih Siswa --</option>
                        <?php while ($s = mysqli_fetch_assoc($daftar_siswa)): ?>
                            <option value="<?= $s['id'] ?>">
                                <?= h($s['username'] . " - " . $s['nama'] . " (" . $s['kelas'] . ")" . ($s['sanksi'] ? " [SANKSI]" : "")) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Pilih Buku Tersedia</label>
                    <select name="id_buku" class="form-select rounded-3" required>
                        <option value="">-- Pilih Judul Buku --</option>
                        <?php while ($b = mysqli_fetch_assoc($daftar_buku)): ?>
                            <option value="<?= $b['id'] ?>">
                                <?= h($b['kode_buku'] . " - " . $b['judul'] . " (Rak " . $b['rak'] . " • Stok: " . $b['stok'] . ")") ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Tanggal Pinjam</label>
                    <input class="form-control rounded-3 bg-light" value="<?= tgl($hari) ?>" readonly>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Jatuh Tempo (7 Hari)</label>
                    <input class="form-control rounded-3 bg-light" value="<?= tgl($tempo) ?>" readonly>
                </div>
                <div class="col-12 d-flex gap-2 pt-2">
                    <button type="submit" name="simpan" class="btn btn-biru px-4"><i class="bi bi-check-lg me-1"></i>Simpan Transaksi</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary rounded-3">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-ui p-4 h-100">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-info-circle text-biru me-2"></i>Ketentuan Peminjaman</h2>
            <ul class="small text-muted ps-3 mb-0 d-flex flex-column gap-2">
                <li>Durasi peminjaman standar adalah <strong>7 hari kalender</strong> sejak tanggal transaksi.</li>
                <li>Siswa yang berstatus <strong>Terkena Sanksi</strong> tidak dapat melakukan peminjaman baru.</li>
                <li>Satu siswa tidak diperbolehkan meminjam 2 eksemplar dengan judul buku yang sama secara bersamaan.</li>
                <li>Stok buku akan berkurang otomatis setelah transaksi disimpan.</li>
            </ul>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
