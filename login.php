<?php
// login.php - FR-01 Autentikasi, NFR-06 pesan error, NFR-09 mekanisme autentikasi
require 'koneksi.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

// Token CSRF
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $token    = $_POST['csrf'] ?? '';

    if (!hash_equals($_SESSION['csrf'], $token)) {
        $error = 'Sesi tidak valid. Silakan muat ulang halaman.';
    } elseif ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $db->prepare('SELECT id, username, password, nama, role FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'       => $user['id'],
                'username' => $user['username'],
                'nama'     => $user['nama'],
                'role'     => $user['role'],
            ];
            header('Location: dashboard.php');
            exit;
        }
        // Pesan sengaja dibuat umum agar tidak membocorkan username mana yang valid
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SIPERPUS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth">
    <main class="card">
        <h1>SIPERPUS</h1>
        <p class="sub">Sistem Informasi Perpustakaan</p>

        <?php if ($error): ?>
            <div class="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">

            <label for="username">Username / NIS</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
