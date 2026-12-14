<?php
// layout/atas.php
// Bagian atas halaman setelah login: <head>, header, sidebar, dan pesan sekali tampil.
// Halaman yang memakainya harus mengisi $judul terlebih dahulu. Penutupnya: layout/bawah.php

$peran = $_SESSION['peran'];
$menu_aktif = $menu_aktif ?? basename($_SERVER['SCRIPT_NAME']);   // halaman boleh menimpa (mis. soal.php -> instrumen.php)

// menu sidebar: [label, file, ikon]. Semua file ada di folder peran masing-masing.
$semua_menu = [
    'admin' => [
        ['Dashboard', 'dashboard.php', 'layout-dashboard'],
        ['Mahasiswa', 'mahasiswa.php', 'graduation-cap'],
        ['Konselor', 'konselor.php', 'users'],
        ['Layanan', 'layanan.php', 'heart-handshake'],
        ['Instrumen Asesmen', 'instrumen.php', 'clipboard-list'],
        ['Janji Konseling', 'janji.php', 'calendar-check'],
        ['Hasil Asesmen', 'hasil_asesmen.php', 'chart-bar'],
    ],
    'konselor' => [
        ['Dashboard', 'dashboard.php', 'layout-dashboard'],
        ['Jadwal Praktik', 'jadwal.php', 'calendar-clock'],
        ['Janji Masuk', 'janji.php', 'calendar-check'],
        ['Sesi Konseling', 'sesi.php', 'messages-square'],
        ['Catatan Konseling', 'catatan.php', 'notebook-pen'],
    ],
    'mahasiswa' => [
        ['Dashboard', 'dashboard.php', 'layout-dashboard'],
        ['Asesmen', 'asesmen.php', 'clipboard-pen'],
        ['Riwayat Asesmen', 'riwayat.php', 'chart-bar'],
        ['Jadwal Konselor', 'jadwal.php', 'calendar-days'],
        ['Janji Saya', 'janji.php', 'calendar-check'],
    ],
];
$menu = $semua_menu[$peran];

// pesan sekali tampil: $_SESSION['pesan'] = ['teks', 'ok' atau 'error']
$pesan = $_SESSION['pesan'] ?? null;
unset($_SESSION['pesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul) ?> - MindSpace</title>
    <link rel="icon" type="image/svg+xml" href="../assets/logo/mindspace-icon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500;600;700&family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
    <?php include __DIR__ . '/tailwind.php'; ?>
</head>
<body class="bg-paper text-ink font-sans leading-[1.55]">
<div class="min-h-screen">

    <!-- header -->
    <header class="sticky top-0 z-30 h-[3.75rem] px-4 md:px-6 flex items-center gap-3 md:gap-6 bg-brand-dark text-paper border-b border-paper/10">
        <a href="dashboard.php" class="flex items-center md:w-[calc(16rem-1.5rem)]"><img src="../assets/logo/mindspace-logo-dark.svg" alt="MindSpace" class="h-9 w-auto"></a>
        <div class="hidden md:block flex-1 font-ui font-medium text-paper/70"><?= htmlspecialchars($judul) ?></div>
        <form method="POST" action="../logout.php" class="flex items-center gap-3 m-0 ml-auto md:ml-0">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <span class="grid place-items-center w-[2.1rem] h-[2.1rem] rounded-full bg-accent text-brand-dark font-display font-bold"><?= htmlspecialchars(mb_strtoupper(mb_substr($_SESSION['nama'], 0, 1))) ?></span>
            <span class="hidden md:flex flex-col leading-[1.2]">
                <strong class="font-ui text-sm font-semibold"><?= htmlspecialchars($_SESSION['nama']) ?></strong>
                <small class="text-accent text-xs"><?= ucfirst($peran) ?></small>
            </span>
            <button type="submit" class="tombol bg-transparent border border-paper/10 hover:bg-brand">Keluar</button>
        </form>
    </header>

    <div class="flex flex-col md:flex-row items-start">
        <!-- sidebar -->
        <aside class="w-full md:w-64 shrink-0 md:sticky md:top-[3.75rem] md:h-[calc(100vh-3.75rem)] md:overflow-y-auto bg-brand-dark px-4 py-3 md:py-5">
            <nav class="flex md:block gap-1 overflow-x-auto">
                <?php foreach ($menu as $item) { ?>
                    <a href="<?= $item[1] ?>"
                       class="ikon flex items-center gap-[.65rem] px-4 py-[.6rem] md:mb-1 whitespace-nowrap rounded font-ui font-medium <?= $item[1] === $menu_aktif ? 'bg-brand text-white' : 'text-paper/70 hover:bg-paper/10 hover:text-white' ?>">
                        <?= file_get_contents(__DIR__ . '/../assets/icons/' . $item[2] . '.svg') ?>
                        <span><?= $item[0] ?></span>
                    </a>
                <?php } ?>
            </nav>
        </aside>

        <main class="flex-1 min-w-0 w-full p-5 md:p-8"><div class="max-w-[68rem] mx-auto">

<?php if ($pesan) { ?>
            <div class="alert <?= $pesan[1] === 'error' ? 'alert-error' : 'alert-ok' ?>"><?= htmlspecialchars($pesan[0]) ?></div>
<?php } ?>
