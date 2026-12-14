<?php
// login.php : halaman masuk untuk tiga peran. Peran dipilih lewat alamat: login.php?sebagai=mahasiswa|konselor|admin
//   mahasiswa -> NIM            + password (Pengguna.password_hash)
//   konselor  -> nomor izin praktik + password (Pengguna.password_hash)
//   admin     -> username_admin + password (Admin.password_admin)
include 'koneksi.php';

// sudah login -> langsung ke dashboard
if (isset($_SESSION['peran'])) {
    header('Location: ' . $_SESSION['peran'] . '/dashboard.php');
    exit;
}

$sebagai = $_GET['sebagai'] ?? 'mahasiswa';
if (!in_array($sebagai, ['mahasiswa', 'konselor', 'admin'], true)) {
    $sebagai = 'mahasiswa';
}

$teks = [
    'mahasiswa' => ['judul' => 'Login Mahasiswa', 'label' => 'NIM',                'info' => 'Login untuk mengakses asesmen dan jadwal konseling.'],
    'konselor'  => ['judul' => 'Login Konselor',  'label' => 'Nomor Izin Praktik', 'info' => 'Login untuk mengelola jadwal dan sesi konseling.'],
    'admin'     => ['judul' => 'Login Admin',     'label' => 'Username',           'info' => 'Login untuk mengelola data MindSpace.'],
][$sebagai];

$identitas = '';
$error = '';

// ===== PROSES LOGIN =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identitas = trim($_POST['identitas'] ?? '');
    $password  = $_POST['password'] ?? '';

    // Tiap peran dicari di tabelnya sendiri. Hasilnya diberi nama kolom yang sama:
    // id_profil (id_mahasiswa / id_konselor / id_admin), nama (yang tampil di header), hash (password).
    if ($sebagai === 'mahasiswa') {
        $sql = "SELECT m.id_mahasiswa AS id_profil, m.nim AS nama, p.id_akun, p.password_hash AS hash
                FROM Mahasiswa m
                JOIN Pengguna p ON p.id_akun = m.id_akun
                WHERE m.nim = ?";
    } elseif ($sebagai === 'konselor') {
        $sql = "SELECT k.id_konselor AS id_profil, k.nomor_izin_praktik AS nama, p.id_akun, p.password_hash AS hash
                FROM Konselor k
                JOIN Pengguna p ON p.id_akun = k.id_akun
                WHERE k.nomor_izin_praktik = ?";
    } else {
        $sql = "SELECT id_admin AS id_profil, username_admin AS nama, id_akun, password_admin AS hash
                FROM Admin
                WHERE username_admin = ?";
    }
    $hasil = mysqli_execute_query($koneksi, $sql, [$identitas]);
    $akun  = mysqli_fetch_assoc($hasil);

    if ($akun && password_verify($password, $akun['hash'])) {
        session_regenerate_id(true);
        $_SESSION['peran']     = $sebagai;
        $_SESSION['id_akun']   = $akun['id_akun'];
        $_SESSION['id_profil'] = $akun['id_profil'];
        $_SESSION['nama']      = $akun['nama'];
        header('Location: ' . $sebagai . '/dashboard.php');
        exit;
    }
    $error = $teks['label'] . ' atau password salah.';
}

$pesan = $_SESSION['pesan'] ?? null;   // mis. "Pendaftaran berhasil"
unset($_SESSION['pesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $teks['judul'] ?> - MindSpace</title>
    <link rel="icon" type="image/svg+xml" href="assets/logo/mindspace-icon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <?php include 'layout/tailwind.php'; ?>
</head>
<body class="font-sans text-ink bg-paper min-h-screen">
<div class="min-h-screen grid lg:grid-cols-[1fr_1.1fr]">

    <!-- panel kiri (hanya di layar lebar) -->
    <aside class="hidden lg:flex relative overflow-hidden bg-brand-dark text-white flex-col justify-between p-12">
        <div class="absolute -top-24 -right-24 w-[360px] h-[360px] rounded-full bg-brand/40"></div>
        <div class="absolute -bottom-32 -left-20 w-[300px] h-[300px] rounded-full bg-accent/20"></div>
        <a href="index.php" class="relative"><img src="assets/logo/mindspace-logo-dark.svg" alt="MindSpace" class="h-10 w-auto"></a>
        <div class="relative">
            <h2 class="font-display text-4xl font-extrabold leading-tight tracking-tight">Find Your Space,<br><span class="text-accent">Find Your Peace.</span></h2>
            <p class="mt-4 text-sm leading-relaxed text-[#C5D2C8] max-w-sm">Ruang aman bagi mahasiswa untuk mengenali diri, mendapatkan dukungan, dan menjaga kesehatan mental.</p>
        </div>
        <small class="relative text-xs text-[#B9C9BE]">&copy; <?= date('Y') ?> MindSpace</small>
    </aside>

    <!-- form -->
    <main class="flex items-center justify-center p-6">
        <div class="w-full max-w-md">
            <a href="index.php" class="lg:hidden block mb-8"><img src="assets/logo/mindspace-logo.svg" alt="MindSpace" class="h-11 w-auto"></a>

            <h1 class="font-display text-3xl font-extrabold tracking-tight"><?= $teks['judul'] ?></h1>
            <p class="mt-2 mb-8 text-sm text-muted"><?= $teks['info'] ?></p>

            <?php if ($pesan) { ?>
                <div class="alert <?= $pesan[1] === 'error' ? 'alert-error' : 'alert-ok' ?>"><?= htmlspecialchars($pesan[0]) ?></div>
            <?php } ?>
            <?php if ($error) { ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php } ?>

            <form method="POST" action="login.php?sebagai=<?= $sebagai ?>" class="space-y-5">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <div>
                    <label for="identitas" class="label"><?= $teks['label'] ?></label>
                    <input id="identitas" name="identitas" type="text" class="input" value="<?= htmlspecialchars($identitas) ?>" required autofocus>
                </div>
                <div>
                    <label for="password" class="label">Password</label>
                    <input id="password" name="password" type="password" class="input" required>
                </div>
                <button type="submit" class="tombol w-full justify-center rounded-lg py-3 font-semibold">Masuk</button>
            </form>

            <div class="mt-6 space-y-2 text-sm">
                <?php if ($sebagai === 'mahasiswa') { ?>
                    <p><a href="daftar.php" class="font-medium text-brand underline underline-offset-2">Belum punya akun? Daftar sebagai mahasiswa</a></p>
                    <p class="text-muted">Masuk sebagai <a href="login.php?sebagai=konselor" class="underline">konselor</a> atau <a href="login.php?sebagai=admin" class="underline">admin</a></p>
                <?php } else { ?>
                    <p><a href="login.php" class="font-medium text-brand underline underline-offset-2">Masuk sebagai mahasiswa</a></p>
                <?php } ?>
                <p><a href="index.php" class="text-muted hover:text-brand">Kembali ke beranda</a></p>
            </div>
        </div>
    </main>

</div>
</body>
</html>
