<?php
    // layout bersama: sidebar untuk user yang login, kartu di tengah untuk tamu
    $currentUser = auth();
    $menu = $currentUser ? (require BASE_PATH . '/config/menu.php')[$currentUser['role']] : [];
    $activeMenu = active_menu($menu, $_GET['page'] ?? '', $_GET['action'] ?? 'index');
    $flash = flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'MindSpace') ?> - MindSpace</title>
    <link rel="icon" type="image/svg+xml" href="assets/logo/mindspace-icon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500;600;700&family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
    <?php include __DIR__ . '/tailwind.php'; ?>
</head>
<body class="bg-paper text-ink font-sans leading-[1.55]">
<?php if ($currentUser): ?>
<div class="min-h-screen">
    <header class="sticky top-0 z-30 h-[3.75rem] px-4 md:px-6 flex items-center gap-3 md:gap-6 bg-brand-dark text-paper border-b border-paper/10">
        <a href="<?= url('dashboard') ?>" class="flex items-center md:w-[calc(16rem-1.5rem)]"><img src="assets/logo/mindspace-logo-dark.svg" alt="MindSpace" class="h-9 w-auto"></a>
        <div class="hidden md:block flex-1 font-ui font-medium text-paper/70"><?= e($title ?? 'Dashboard') ?></div>
        <form method="POST" action="<?= url('auth', 'logout') ?>" class="flex items-center gap-3 m-0 ml-auto md:ml-0">
            <?= csrf_field() ?>
            <span class="grid place-items-center w-[2.1rem] h-[2.1rem] rounded-full bg-accent text-brand-dark font-display font-bold"><?= e(mb_strtoupper(mb_substr($currentUser['username'], 0, 1))) ?></span>
            <span class="hidden md:flex flex-col leading-[1.2]">
                <strong class="font-ui text-sm font-semibold"><?= e($currentUser['username']) ?></strong>
                <small class="text-accent text-xs"><?= e(ucfirst($currentUser['role'])) ?></small>
            </span>
            <button class="<?= btn('topbar') ?>" type="submit"><?= label_icon('Keluar') ?>Keluar</button>
        </form>
    </header>
    <div class="flex flex-col md:flex-row items-start">
        <aside class="w-full md:w-64 shrink-0 md:sticky md:top-[3.75rem] md:h-[calc(100vh-3.75rem)] md:overflow-y-auto bg-brand-dark px-4 py-3 md:py-5">
            <nav class="flex md:block gap-1 overflow-x-auto">
                <?php foreach ($menu as $i => [$label, $page, $action]): ?>
                    <a class="flex items-center gap-[.65rem] px-4 py-[.6rem] md:mb-1 whitespace-nowrap rounded font-ui font-medium [&_svg]:h-[1.15rem] [&_svg]:w-[1.15rem] <?= $i === $activeMenu
                        ? 'bg-brand text-white [&_svg]:text-white'
                        : 'text-paper/70 hover:bg-paper/10 hover:text-white [&_svg]:text-accent [&_svg]:opacity-80' ?>"
                       href="<?= url($page, $action) ?>"><?= menu_icon($page, $action) ?><span><?= e($label) ?></span></a>
                <?php endforeach; ?>
            </nav>
        </aside>
        <main class="flex-1 min-w-0 w-full p-5 md:p-8"><div class="max-w-[68rem] mx-auto">
<?php else: ?>
<main class="min-h-screen flex items-center justify-center p-6"><div class="w-full max-w-md">
    <div class="text-center mb-6">
        <a href="index.php" class="inline-block"><img src="assets/logo/mindspace-logo.svg" alt="MindSpace" class="h-14 w-auto mx-auto"></a>
        <div class="text-muted mt-2">Ruang aman untuk kesehatan mental mahasiswa</div>
    </div>
<?php endif; ?>

<?php if ($flash): ?>
    <div class="rounded px-4 py-3 mb-4 <?= $flash['type'] === 'error' ? 'bg-[#fdeceb] text-[#9b2c2c]' : 'bg-[#e4f5ec] text-[#276749]' ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
