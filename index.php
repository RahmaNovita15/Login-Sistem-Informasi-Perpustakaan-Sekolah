<?php
include "koneksi.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
} elseif ($_SESSION['user']['role'] == 'petugas') {
    header("Location: dashboard.php");
} else {
    header("Location: beranda.php");
}
exit;
