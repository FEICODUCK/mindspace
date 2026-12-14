<?php
// koneksi.php
// Di-include oleh SEMUA halaman. Isinya: pengaturan dasar, koneksi database, sesi, dan pengaman CSRF.

// if (PHP_VERSION_ID < 80200) {
//     die('MindSpace membutuhkan PHP 8.2 atau lebih baru (fungsi mysqli_execute_query).');
// }

date_default_timezone_set('Asia/Jakarta');
session_start();

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'mindspace';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // error SQL dilempar sebagai exception
try {
    $koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_nama);
    mysqli_set_charset($koneksi, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

// ---------- CSRF: setiap form POST wajib membawa input hidden "csrf" ----------
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token_kiriman = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
    if (!hash_equals($_SESSION['csrf'], $token_kiriman)) {
        http_response_code(419);
        die('Sesi formulir sudah kedaluwarsa. Kembali, muat ulang halaman, lalu coba lagi.');
    }
}

/*
 CARA PAKAI QUERY di seluruh aplikasi (mysqli_execute_query, tanda ? diisi dari array):

   // banyak baris
   $hasil  = mysqli_execute_query($koneksi, "SELECT * FROM Layanan WHERE durasi_menit > ?", [30]);
   $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

   // satu baris (false jika tidak ada)
   $hasil   = mysqli_execute_query($koneksi, "SELECT * FROM Layanan WHERE id_layanan = ?", [$id]);
   $layanan = mysqli_fetch_assoc($hasil);

   // tambah / ubah / hapus
   mysqli_execute_query($koneksi, "DELETE FROM Layanan WHERE id_layanan = ?", [$id]);
*/
