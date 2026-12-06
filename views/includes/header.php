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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500;600;700&family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php if ($currentUser): ?>
<div class="app-shell">
    <header class="topbar">
        <a href="<?= url('dashboard') ?>" class="topbar-brand"><?= icon('sprout') ?><span>MindSpace</span></a>
        <div class="topbar-title"><?= e($title ?? 'Dashboard') ?></div>
        <form method="POST" action="<?= url('auth', 'logout') ?>" class="topbar-user">
            <?= csrf_field() ?>
            <span class="avatar"><?= e(mb_strtoupper(mb_substr($currentUser['username'], 0, 1))) ?></span>
            <span class="user-meta">
                <strong><?= e($currentUser['username']) ?></strong>
                <small><?= e(ucfirst($currentUser['role'])) ?></small>
            </span>
            <button class="btn btn-topbar" type="submit"><?= label_icon('Keluar') ?>Keluar</button>
        </form>
    </header>
    <div class="app-body">
        <aside class="sidebar">
            <nav>
                <?php foreach ($menu as $i => [$label, $page, $action]): ?>
                    <a class="nav-link <?= $i === $activeMenu ? 'active' : '' ?>" href="<?= url($page, $action) ?>"><?= menu_icon($page, $action) ?><span><?= e($label) ?></span></a>
                <?php endforeach; ?>
            </nav>
        </aside>
        <main class="app-main"><div class="app-content">
<?php else: ?>
<main class="min-h-screen flex items-center justify-center p-6"><div class="w-full max-w-md">
    <div class="text-center mb-6">
        <a href="index.php" style="text-decoration: none"><div class="brand-mark justify-center text-3xl font-semibold" style="color: var(--brand-dark)"><?= icon('sprout') ?>MindSpace</div></a>
        <div class="muted">Ruang aman untuk kesehatan mental mahasiswa</div>
    </div>
<?php endif; ?>

<?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
