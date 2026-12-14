<?php
// daftar.php : pendaftaran mandiri khusus mahasiswa.
// Dua tabel terisi sekaligus: Pengguna (akun + password) lalu Mahasiswa (data akademik).
include 'koneksi.php';

if (isset($_SESSION['peran'])) {
    header('Location: ' . $_SESSION['peran'] . '/dashboard.php');
    exit;
}

$form  = ['nim' => '', 'fakultas' => '', 'angkatan' => ''];
$error = [];

// ===== PROSES DAFTAR =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['nim']      = trim($_POST['nim'] ?? '');
    $form['fakultas'] = trim($_POST['fakultas'] ?? '');
    $form['angkatan'] = trim($_POST['angkatan'] ?? '');
    $password         = $_POST['password'] ?? '';

    // validasi
    if ($form['nim'] === '' || mb_strlen($form['nim']) > 20) $error[] = 'NIM wajib diisi (maksimal 20 karakter).';
    if ($form['fakultas'] === '' || mb_strlen($form['fakultas']) > 255) $error[] = 'Fakultas wajib diisi (maksimal 255 karakter).';
    if (!ctype_digit($form['angkatan']) || $form['angkatan'] < 2000 || $form['angkatan'] > date('Y') + 1) $error[] = 'Angkatan tidak valid.';
    if (strlen($password) < 6) $error[] = 'Password minimal 6 karakter.';

    // simpan: kalau salah satu INSERT gagal, keduanya dibatalkan (transaksi)
    if (!$error) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        mysqli_begin_transaction($koneksi);
        try {
            mysqli_execute_query($koneksi,
                "INSERT INTO Pengguna (password_hash, tanggal_daftar) VALUES (?, CURDATE())",
                [$hash]);
            $id_akun = mysqli_insert_id($koneksi);

            mysqli_execute_query($koneksi,
                "INSERT INTO Mahasiswa (nim, fakultas, angkatan, id_akun) VALUES (?, ?, ?, ?)",
                [$form['nim'], $form['fakultas'], $form['angkatan'], $id_akun]);

            mysqli_commit($koneksi);
            $_SESSION['pesan'] = ['Pendaftaran berhasil. Silakan masuk.', 'ok'];
            header('Location: login.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $kode_error = mysqli_errno($koneksi);   // kode error MySQL (dibaca sebelum rollback)
            mysqli_rollback($koneksi);
            if ($kode_error != 1062) throw $e;      // 1062 = nilai UNIQUE (NIM) sudah ada
            $error[] = 'NIM ini sudah terdaftar.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa - MindSpace</title>
    <link rel="icon" type="image/svg+xml" href="assets/logo/mindspace-icon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <?php include 'layout/tailwind.php'; ?>
</head>
<body class="font-sans text-ink bg-paper min-h-screen">
<div class="min-h-screen grid lg:grid-cols-[1fr_1.1fr]">

    <aside class="hidden lg:flex relative overflow-hidden bg-brand-dark text-white flex-col justify-between p-12">
        <div class="absolute -top-24 -right-24 w-[360px] h-[360px] rounded-full bg-brand/40"></div>
        <div class="absolute -bottom-32 -left-20 w-[300px] h-[300px] rounded-full bg-accent/20"></div>
        <a href="index.php" class="relative"><img src="assets/logo/mindspace-logo-dark.svg" alt="MindSpace" class="h-10 w-auto"></a>
        <div class="relative">
            <h2 class="font-display text-4xl font-extrabold leading-tight tracking-tight">You Don't Have to<br><span class="text-accent">Figure It All Out Alone.</span></h2>
            <p class="mt-4 text-sm leading-relaxed text-[#C5D2C8] max-w-sm">Buat akun mahasiswa, isi asesmen, lalu buat janji dengan konselor kampus.</p>
        </div>
        <small class="relative text-xs text-[#B9C9BE]">&copy; <?= date('Y') ?> MindSpace</small>
    </aside>

    <main class="flex items-center justify-center p-6 py-10">
        <div class="w-full max-w-md">
            <a href="index.php" class="lg:hidden block mb-8"><img src="assets/logo/mindspace-logo.svg" alt="MindSpace" class="h-11 w-auto"></a>

            <h1 class="font-display text-3xl font-extrabold tracking-tight">Daftar Mahasiswa</h1>
            <p class="mt-2 mb-8 text-sm text-muted">Daftarkan akun mahasiswa menggunakan informasi akademikmu.</p>

            <?php if ($error) { ?>
                <div class="alert alert-error">
                    <ul class="list-disc ml-5"><?php foreach ($error as $pesan_error) { ?><li><?= htmlspecialchars($pesan_error) ?></li><?php } ?></ul>
                </div>
            <?php } ?>

            <form method="POST" action="daftar.php" class="space-y-5">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <div>
                    <label for="nim" class="label">NIM</label>
                    <input id="nim" name="nim" type="text" maxlength="20" class="input" value="<?= htmlspecialchars($form['nim']) ?>" required>
                </div>
                <div>
                    <label for="fakultas" class="label">Fakultas</label>
                    <input id="fakultas" name="fakultas" type="text" maxlength="255" class="input" value="<?= htmlspecialchars($form['fakultas']) ?>" required>
                </div>
                <div>
                    <label for="angkatan" class="label">Angkatan</label>
                    <input id="angkatan" name="angkatan" type="number" min="2000" max="<?= date('Y') + 1 ?>" class="input" value="<?= htmlspecialchars($form['angkatan']) ?>" required>
                </div>
                <div>
                    <label for="password" class="label">Password</label>
                    <input id="password" name="password" type="password" class="input" required>
                    <p class="bantuan">Minimal 6 karakter.</p>
                </div>
                <button type="submit" class="tombol w-full justify-center rounded-lg py-3 font-semibold">Daftar</button>
            </form>

            <div class="mt-6 space-y-2 text-sm">
                <p><a href="login.php" class="font-medium text-brand underline underline-offset-2">Sudah punya akun? Masuk</a></p>
                <p><a href="index.php" class="text-muted hover:text-brand">Kembali ke beranda</a></p>
            </div>
        </div>
    </main>

</div>
</body>
</html>
