<?php
/* Halaman masuk (mahasiswa, konselor, admin). Variabel: $title, $role, $errors, $username, $action, $links */
$flash = flash();
$subtitle = [
    'mahasiswa' => 'Masuk untuk mengakses asesmen dan jadwal konseling.',
    'konselor'  => 'Masuk untuk mengelola jadwal dan sesi konseling.',
    'admin'     => 'Masuk untuk mengelola data MindSpace.',
][$role] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include __DIR__ . '/head.php'; ?>
</head>
<body class="font-sans text-hp-dark bg-hp-cream min-h-screen">
<div class="min-h-screen grid lg:grid-cols-[1fr_1.1fr]">

    <!-- panel kiri (hanya di layar lebar) -->
    <aside class="hidden lg:flex relative overflow-hidden bg-hp-dark text-white flex-col justify-between p-12">
        <div class="absolute -top-24 -right-24 w-[360px] h-[360px] rounded-full bg-hp-green/40"></div>
        <div class="absolute -bottom-32 -left-20 w-[300px] h-[300px] rounded-full bg-hp-sage/20"></div>
        <a href="index.php" class="relative"><img src="assets/logo/mindspace-logo-dark.svg" alt="MindSpace" class="h-10 w-auto"></a>
        <div class="relative">
            <h2 class="font-jakarta text-4xl font-extrabold leading-tight tracking-tight">Find Your Space,<br><span class="text-hp-sage">Find Your Peace.</span></h2>
            <p class="mt-4 text-sm leading-relaxed text-[#C5D2C8] max-w-sm">Ruang aman bagi mahasiswa untuk mengenali diri, mendapatkan dukungan, dan menjaga kesehatan mental.</p>
        </div>
        <small class="relative text-xs text-[#B9C9BE]">&copy; <?= date('Y') ?> MindSpace</small>
    </aside>

    <!-- form -->
    <main class="flex items-center justify-center p-6">
        <div class="w-full max-w-md">
            <a href="index.php" class="lg:hidden block mb-8"><img src="assets/logo/mindspace-logo.svg" alt="MindSpace" class="h-11 w-auto"></a>

            <h1 class="font-jakarta text-3xl font-extrabold tracking-tight"><?= e($title) ?></h1>
            <p class="mt-2 mb-8 text-sm text-hp-muted"><?= e($subtitle) ?></p>

            <?php if ($flash): ?>
                <div class="mb-5 rounded-md px-4 py-3 text-sm <?= $flash['type'] === 'error' ? 'bg-[#fdeceb] text-[#9b2c2c]' : 'bg-[#e4f5ec] text-[#276749]' ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="mb-5 rounded-md px-4 py-3 text-sm bg-[#fdeceb] text-[#9b2c2c]">
                    <ul class="list-disc ml-5"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= e($action) ?>" class="space-y-5">
                <?= csrf_field() ?>
                <div>
                    <label for="username" class="block mb-1.5 text-sm font-medium">Username</label>
                    <input id="username" name="username" type="text" value="<?= e($username) ?>" required autofocus autocomplete="username"
                           class="w-full rounded-lg border border-[#d3d8cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-hp-green focus:ring-2 focus:ring-hp-green/30">
                </div>
                <div>
                    <label for="password" class="block mb-1.5 text-sm font-medium">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password"
                           class="w-full rounded-lg border border-[#d3d8cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-hp-green focus:ring-2 focus:ring-hp-green/30">
                </div>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-hp-green px-4 py-3 text-sm font-semibold text-white transition hover:bg-hp-dark [&_svg]:h-4 [&_svg]:w-4">
                    <?= icon('log-in') ?>Masuk
                </button>
            </form>

            <div class="mt-6 space-y-2 text-sm">
                <?php foreach ($links as $label => $href): ?>
                    <p><a href="<?= e($href) ?>" class="font-medium text-hp-green underline underline-offset-2 hover:text-hp-dark"><?= e($label) ?></a></p>
                <?php endforeach; ?>
                <p><a href="index.php" class="text-hp-muted hover:text-hp-green">&larr; Kembali ke beranda</a></p>
            </div>
        </div>
    </main>

</div>
</body>
</html>
