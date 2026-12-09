<?php
include "koneksi.php";

if (isset($_POST['username'])) {
    $nama     = esc($_POST['nama']);
    $username = esc($_POST['username']);
    $no_hp    = esc($_POST['no_hp']);
    $password = $_POST['password'];

    if ($_POST['kode'] != KODE_PETUGAS) {
        gagal('Kode petugas salah');
    }
    if (strlen($password) < 6) {
        gagal('Kata sandi minimal 6 karakter');
    }
    if ($password != $_POST['ulang']) {
        gagal('Konfirmasi kata sandi tidak sama');
    }

    $cek = mysqli_query($koneksi, "SELECT id FROM user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        gagal('Username sudah terdaftar');
    }

    // Upload foto profil petugas (opsional)
    $foto = '';
    if (!empty($_FILES['foto']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) || $_FILES['foto']['size'] > 2097152) {
            gagal('Foto profil harus JPG/PNG/WEBP maksimal 2 MB');
        }
        $foto = uniqid('profil_') . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto);
    }
    $foto = esc($foto);

    $md5 = md5($password);
    $query = mysqli_query($koneksi, "INSERT INTO user (username, password, nama, role, no_hp, foto, sanksi)
        VALUES ('$username', '$md5', '$nama', 'petugas', '$no_hp', '$foto', 0)");

    if ($query) {
        pesan('Pendaftaran akun petugas berhasil, silakan masuk', 'login_petugas.php');
    } else {
        gagal('Pendaftaran gagal');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Petugas | SIPERPUS</title>
    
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
    <div class="form-card p-4 p-md-5" style="width:100%; max-width:440px;">
        <span class="badge rounded-pill px-3 py-2 mb-2" style="background:#eff6ff; color:#2563eb;">SIPERPUS</span>
        <h1 class="h4 fw-bold mb-1">Daftar Akun Petugas</h1>
        <p class="text-muted small mb-3">Lengkapi data diri petugas perpustakaan.</p>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Kode Petugas</label>
                <input type="password" name="kode" class="form-control rounded-3" placeholder="Kode rahasia dari sekolah" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">NIP / Username</label>
                <input type="text" name="username" class="form-control rounded-3" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control rounded-3" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">No. HP (untuk lupa kata sandi)</label>
                <input type="text" name="no_hp" class="form-control rounded-3" placeholder="0812xxxxxxxx" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Foto Profil (Opsional, maks 2 MB)</label>
                <input type="file" name="foto" accept="image/*" class="form-control rounded-3">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Kata Sandi</label>
                <input type="password" name="password" class="form-control rounded-3 sandi" placeholder="Minimal 6 karakter" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold text-secondary">Ulangi Kata Sandi</label>
                <input type="password" name="ulang" class="form-control rounded-3 sandi" required>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="lihat" onclick="lihatSandi(this)">
                <label class="form-check-label small text-secondary" for="lihat">Lihat kata sandi</label>
            </div>
            <button type="submit" class="btn btn-biru w-100">Daftar Akun</button>
        </form>

        <p class="text-center small text-muted mt-3 mb-0">
            Sudah punya akun? <a href="login_petugas.php" class="fw-semibold text-decoration-none" style="color:#2563eb;">Masuk</a>
        </p>
    </div>
    <script>
        function lihatSandi(cb) {
            document.querySelectorAll(".sandi").forEach(function (i) { i.type = cb.checked ? "text" : "password"; });
        }
    </script>
</body>
</html>
