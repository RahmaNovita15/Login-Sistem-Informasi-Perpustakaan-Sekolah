<?php
include "cek.php";

$batas = date('Y-m-d', strtotime('+2 days'));

if ($role == 'petugas') {
    $notif = mysqli_query($koneksi, "SELECT p.*, u.nama, u.kelas, u.no_hp, u.foto, b.judul
        FROM peminjaman p JOIN user u ON p.id_siswa=u.id JOIN buku b ON p.id_buku=b.id
        WHERE p.status='Dipinjam' AND p.tgl_jatuh_tempo <= '$batas' ORDER BY p.tgl_jatuh_tempo");
    $stok_habis = mysqli_query($koneksi, "SELECT judul, kode_buku FROM buku WHERE stok <= 0");
} else {
    $id = (int)$user['id'];
    $notif = mysqli_query($koneksi, "SELECT p.*, b.judul, b.kode_buku FROM peminjaman p JOIN buku b ON p.id_buku=b.id
        WHERE p.id_siswa=$id AND p.status='Dipinjam' AND p.tgl_jatuh_tempo <= '$batas' ORDER BY p.tgl_jatuh_tempo");
}

$judul = "Notifikasi";
include "header.php";
?>
<div class="card-ui p-3 p-md-4">
    <h1 class="h5 fw-bold mb-1"><?= $role == 'petugas' ? 'Peringatan Keterlambatan & Jatuh Tempo' : 'Notifikasi & Pengingat' ?></h1>
    <p class="text-muted small mb-4">Pemantauan batas waktu pengembalian buku dan status stok perpustakaan.</p>

    <?php if (mysqli_num_rows($notif) == 0): ?>
        <div class="text-center text-muted py-4">
            <i class="bi bi-bell-slash fs-2 d-block mb-2"></i>
            Tidak ada pengingat jatuh tempo saat ini.
        </div>
    <?php endif; ?>

    <div class="d-flex flex-column gap-3">
    <?php while ($n = mysqli_fetch_assoc($notif)): $s = sisa_hari($n['tgl_jatuh_tempo']); ?>
        <div class="border rounded-4 p-3 d-flex flex-wrap justify-content-between align-items-center gap-3 <?= $s < 0 ? 'border-danger border-opacity-50 bg-danger bg-opacity-10' : 'border-warning border-opacity-50 bg-warning bg-opacity-10' ?>">
            <div class="d-flex align-items-center gap-3">
                <?php if ($role == 'petugas') echo avatar($n, 42); ?>
                <div>
                    <?php if ($role == 'petugas'): ?>
                        <div class="fw-bold"><?= h($n['nama']) ?> <span class="badge bg-white text-dark border ms-1"><?= h($n['kelas']) ?></span></div>
                    <?php endif; ?>
                    <div class="fw-semibold"><?= h($n['judul']) ?></div>
                    <small class="text-muted">
                        <?= $s < 0 ? 'Terlambat ' . abs($s) . ' hari' : ($s == 0 ? 'Jatuh tempo hari ini' : "Segera jatuh tempo ($s hari lagi)") ?>
                        • Batas: <?= tgl($n['tgl_jatuh_tempo']) ?>
                    </small>
                </div>
            </div>

          <?php if ($role == 'petugas' && $n['no_hp']):
    $wa = preg_replace('/\D/', '', $n['no_hp']);
    if ($wa[0] == '0') $wa = '62' . substr($wa, 1);
    $teks = "Halo {$n['nama']}, pengingat dari Perpustakaan SMA Negeri 1 Lemong: buku \"{$n['judul']}\" "
          . ($s < 0 ? "sudah terlambat " . abs($s) . " hari" : "jatuh tempo " . tgl($n['tgl_jatuh_tempo']))
          . ". Mohon segera dikembalikan. Terima kasih."; ?>
    <a class="btn btn-sm btn-success rounded-3 px-3 fw-semibold" target="_blank" href="https://wa.me/<?= $wa ?>?text=<?= rawurlencode($teks) ?>">
        <i class="bi bi-whatsapp me-1"></i>Kirim Pengingat WA
    </a>
<?php endif; ?>
        </div>
    <?php endwhile; ?>

    <?php if ($role == 'petugas'): while ($b = mysqli_fetch_assoc($stok_habis)): ?>
        <div class="border rounded-4 p-3 bg-light d-flex align-items-center gap-3">
            <span class="rounded-circle bg-primary bg-opacity-10 text-biru p-2"><i class="bi bi-info-circle-fill"></i></span>
            <div class="small">
                Stok buku <strong><?= h($b['judul']) ?></strong> (<?= h($b['kode_buku']) ?>) sedang habis. Seluruh eksemplar masih dipinjam siswa.
            </div>
        </div>
    <?php endwhile; endif; ?>
    </div>
</div>
<?php include "footer.php"; ?>
