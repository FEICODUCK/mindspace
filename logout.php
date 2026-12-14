<?php
// logout.php : keluar (hanya lewat tombol "Keluar" yang mengirim POST), lalu kembali ke beranda.
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();
}
header('Location: index.php');
exit;
