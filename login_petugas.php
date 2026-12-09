<?php
include "koneksi.php";

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['username'])) {
    $username = esc($_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password' AND role='petugas'");
    if (mysqli_num_rows($query) == 1) {
        $data = mysqli_fetch_assoc($query);
        unset($data['password']);
        $_SESSION['user'] = $data;
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Username atau kata sandi salah');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Petugas | SIPERPUS</title>
    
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
<body class="d-flex align-items-center py-4">
<div class="container" style="max-width: 980px;">
    <div class="row g-4 align-items-stretch">
        
<div class="col-lg-6 d-none d-lg-block">
    <div class="hero-kiri p-5 h-100 d-flex flex-column justify-content-between">
        <div>
            <div class="d-inline-flex align-items-center gap-2 bg-white bg-opacity-10 rounded-pill px-3 py-2 mb-4">
                <i class="bi bi-book-half"></i>
                <span class="fw-bold small">SIPERPUS</span>
            </div>
            <h2 class="display-6 fw-bold mb-3">Pinjam buku jadi lebih mudah, tanpa catatan manual.</h2>
            <p class="text-white-50 mb-4">Sistem Informasi Perpustakaan Digital SMA Negeri 1 Lemong untuk pengelolaan peminjaman, katalog buku, dan pengingat otomatis.</p>
        </div>
        <div class="d-flex flex-column gap-3 small">
            <div class="d-flex align-items-center gap-3">
                <span class="rounded-circle bg-white bg-opacity-25 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;"><i class="bi bi-search"></i></span>
                <span>Cek ketersediaan stok & lokasi rak buku secara real-time</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="rounded-circle bg-white bg-opacity-25 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;"><i class="bi bi-bell"></i></span>
                <span>Pengingat jatuh tempo otomatis agar bebas keterlambatan</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="rounded-circle bg-white bg-opacity-25 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;"><i class="bi bi-shield-check"></i></span>
                <span>Pencatatan sirkulasi cepat, akurat, dan terintegrasi</span>
            </div>
        </div>
    </div>
</div>

        <div class="col-lg-6 d-flex align-items-center">
            <div class="form-card p-4 p-md-5 w-100">
                <h1 class="h4 fw-bold mb-1">Masuk ke SIPERPUS</h1>
                <p class="text-muted small mb-3">Silakan pilih peran dan masukkan kredensial Anda.</p>

                <div class="tab-role d-grid gap-1 mb-4" style="grid-template-columns: 1fr 1fr;">
                    <a href="login_siswa.php">Siswa</a>
                    <a href="login_petugas.php" class="active">Petugas</a>
                </div>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">NIP / Username</label>
                        <input type="text" name="username" class="form-control rounded-3 py-2" placeholder="Masukkan username petugas" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-secondary">Kata Sandi</label>
                        <input type="password" name="password" class="form-control rounded-3 py-2 sandi" placeholder="Masukkan kata sandi" required>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="lihat" onclick="lihatSandi(this)">
                            <label class="form-check-label small text-secondary" for="lihat">Lihat sandi</label>
                        </div>
                        <a href="lupa_sandi.php?role=petugas" class="small text-decoration-none fw-semibold" style="color:#2563eb;">Lupa kata sandi?</a>
                    </div>
                    <button type="submit" class="btn btn-biru w-100">Masuk</button>
                </form>

                <p class="text-center small text-muted mt-4 mb-0">
                    Belum punya akun petugas? <a href="daftar_petugas.php" class="fw-semibold text-decoration-none" style="color:#2563eb;">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
<script>
    function lihatSandi(cb) {
        document.querySelectorAll(".sandi").forEach(function (i) { i.type = cb.checked ? "text" : "password"; });
    }
</script>
</body>
</html>
