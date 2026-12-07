<?php
/* Halaman daftar mahasiswa. Variabel: $title, $fields, $row, $errors, $action
   $fields berasal dari MahasiswaController::FIELDS (tanpa status_akun), jadi validasi tetap sama. */
$inputClass = 'w-full rounded-lg border border-[#d3d8cc] bg-white px-4 py-3 text-sm outline-none transition focus:border-hp-green focus:ring-2 focus:ring-hp-green/30';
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
            <h2 class="font-jakarta text-4xl font-extrabold leading-tight tracking-tight">You Don't Have to<br><span class="text-hp-sage">Figure It All Out Alone.</span></h2>
            <p class="mt-4 text-sm leading-relaxed text-[#C5D2C8] max-w-sm">Buat akun mahasiswa, isi asesmen, lalu buat janji dengan konselor kampus.</p>
        </div>
        <small class="relative text-xs text-[#B9C9BE]">&copy; <?= date('Y') ?> MindSpace</small>
    </aside>

    <!-- form -->
    <main class="flex items-center justify-center p-6 py-10">
        <div class="w-full max-w-md">
            <a href="index.php" class="lg:hidden block mb-8"><img src="assets/logo/mindspace-logo.svg" alt="MindSpace" class="h-11 w-auto"></a>

            <h1 class="font-jakarta text-3xl font-extrabold tracking-tight"><?= e($title) ?></h1>
            <p class="mt-2 mb-8 text-sm text-hp-muted">Daftarkan akun mahasiswa menggunakan informasi akademikmu.</p>

            <?php if ($errors): ?>
                <div class="mb-5 rounded-md px-4 py-3 text-sm bg-[#fdeceb] text-[#9b2c2c]">
                    <ul class="list-disc ml-5"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= e($action) ?>" class="space-y-5">
                <?= csrf_field() ?>
                <?php foreach ($fields as $name => $field): ?>
                    <?php
                        $type = $field['type'] ?? 'text';
                        $value = $type === 'password' ? '' : ($row[$name] ?? '');
                        $required = ($field['required'] ?? true) ? 'required' : '';
                        $max = isset($field['max']) && $type !== 'number' ? 'maxlength="' . (int) $field['max'] . '"' : '';
                    ?>
                    <div>
                        <label for="<?= e($name) ?>" class="block mb-1.5 text-sm font-medium"><?= e($field['label']) ?></label>

                        <?php if ($type === 'select'): ?>
                            <select id="<?= e($name) ?>" name="<?= e($name) ?>" <?= $required ?> class="<?= $inputClass ?>">
                                <option value="">-- Pilih --</option>
                                <?php foreach (option_map($field['options']) as $optValue => $optLabel): ?>
                                    <option value="<?= e($optValue) ?>" <?= (string) $optValue === (string) $value ? 'selected' : '' ?>><?= e(ucfirst($optLabel)) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php elseif ($type === 'textarea'): ?>
                            <textarea id="<?= e($name) ?>" name="<?= e($name) ?>" rows="3" <?= $max ?> <?= $required ?> class="<?= $inputClass ?>"><?= e($value) ?></textarea>
                        <?php else: ?>
                            <input id="<?= e($name) ?>" name="<?= e($name) ?>" type="<?= e($type) ?>" value="<?= e($value) ?>" <?= $max ?> <?= $required ?>
                                   <?= isset($field['min']) ? 'min="' . (int) $field['min'] . '"' : '' ?>
                                   <?= $type === 'number' && isset($field['max']) ? 'max="' . (int) $field['max'] . '"' : '' ?>
                                   class="<?= $inputClass ?>">
                        <?php endif; ?>

                        <?php if ($name === 'password'): ?>
                            <p class="mt-1 text-xs text-hp-muted">Minimal 6 karakter.</p>
                        <?php elseif (!empty($field['hint'])): ?>
                            <p class="mt-1 text-xs text-hp-muted"><?= e($field['hint']) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-hp-green px-4 py-3 text-sm font-semibold text-white transition hover:bg-hp-dark [&_svg]:h-4 [&_svg]:w-4">
                    <?= icon('user-plus') ?>Daftar
                </button>
            </form>

            <div class="mt-6 space-y-2 text-sm">
                <p><a href="<?= e(url('auth', 'login')) ?>" class="font-medium text-hp-green underline underline-offset-2 hover:text-hp-dark">Sudah punya akun? Masuk</a></p>
                <p><a href="index.php" class="text-hp-muted hover:text-hp-green">&larr; Kembali ke beranda</a></p>
            </div>
        </div>
    </main>

</div>
</body>
</html>
