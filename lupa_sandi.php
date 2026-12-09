<?php
include "koneksi.php";

$role  = ($_GET['role'] ?? $_POST['role'] ?? 'siswa') == 'petugas' ? 'petugas' : 'siswa';
$login = $role == 'petugas' ? 'login_petugas.php' : 'login_siswa.php';
$label = $role == 'petugas' ? 'NIP / Username' : 'NIS';

if (isset($_POST['reset'])) {
    $username = esc($_POST['username']);
    $hp       = preg_replace('/\D/', '', $_POST['no_hp']);
    $baru     = $_POST['password'];

    if (strlen($baru) < 6) {
        gagal('Kata sandi baru minimal 6 karakter');
    }
    if ($baru != $_POST['ulang']) {
        gagal('Konfirmasi kata sandi tidak sama');
    }

    $cek = mysqli_query($koneksi, "SELECT id FROM user WHERE username='$username' AND role='$role'
        AND REPLACE(REPLACE(no_hp,'-',''),' ','')='$hp'");
    if ($hp == '' || mysqli_num_rows($cek) == 0) {
        gagal('Data tidak cocok. Periksa kembali ' . $label . ' dan nomor HP.');
    }

    $md5 = md5($baru);
    mysqli_query($koneksi, "UPDATE user SET password='$md5' WHERE username='$username' AND role='$role'");
    pesan('Kata sandi berhasil diubah, silakan masuk', $login);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Kata Sandi | SIPERPUS</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f4f7fe; min-height: 100vh; }
        .hero-kiri {
            background: linear-gradient(145deg, #2563eb 0%, #1e40af 100%);
            color: #fff;
            border-radius: 24px;
        }
        .form-card {
            background: #fff;
            border: 1px solid #e5eaf5;
            border-radius: 24px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
        }
        .btn-biru { background: #2563eb; border-color: #2563eb; color: #fff; border-radius: 12px; padding: 11px; font-weight: 600; }
        .btn-biru:hover { background: #1d4ed8; border-color: #1d4ed8; color: #fff; }
        .tab-role { background: #f1f5f9; border-radius: 12px; padding: 4px; }
        .tab-role a { border-radius: 9px; font-size: 13.5px; font-weight: 600; padding: 8px; text-align: center; text-decoration: none; color: #64748b; }
        .tab-role a.active { background: #2563eb; color: #fff; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3); }
    </style>

</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="form-card p-4 p-md-5" style="width:100%; max-width:420px;">
        <span class="badge rounded-pill px-3 py-2 mb-2" style="background:#eff6ff; color:#2563eb;">SIPERPUS</span>
        <h1 class="h4 fw-bold mb-1">Lupa Kata Sandi</h1>
        <p class="text-muted small mb-3">Akun <?= $role ?>. Verifikasi <?= $label ?> dan nomor HP terdaftar.</p>

        <form method="post">
            <input type="hidden" name="role" value="<?= $role ?>">
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary"><?= $label ?></label>
                <input type="text" name="username" class="form-control rounded-3" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">No. HP Terdaftar</label>
                <input type="text" name="no_hp" class="form-control rounded-3" placeholder="0812xxxxxxxx" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Kata Sandi Baru</label>
                <input type="password" name="password" class="form-control rounded-3 sandi" placeholder="Minimal 6 karakter" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold text-secondary">Ulangi Kata Sandi Baru</label>
                <input type="password" name="ulang" class="form-control rounded-3 sandi" required>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="lihat" onclick="lihatSandi(this)">
                <label class="form-check-label small text-secondary" for="lihat">Lihat kata sandi</label>
            </div>
            <button type="submit" name="reset" class="btn btn-biru w-100">Simpan Kata Sandi Baru</button>
        </form>

        <p class="text-center small text-muted mt-3 mb-0">
            <a href="<?= $login ?>" class="fw-semibold text-decoration-none" style="color:#2563eb;">Kembali ke halaman masuk</a>
        </p>
    </div>
    <script>
        function lihatSandi(cb) {
            document.querySelectorAll(".sandi").forEach(function (i) { i.type = cb.checked ? "text" : "password"; });
        }
    </script>
</body>
</html>
