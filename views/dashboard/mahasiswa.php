<?php /* Variabel: $mahasiswa, $totalJanji, $totalAsesmen, $totalSesi, $upcoming */ ?>
<section class="flex flex-col items-start md:flex-row md:items-center justify-between gap-6 mb-6 px-8 py-7 bg-brand text-white rounded">
    <div>
        <h2 class="font-display text-2xl font-bold tracking-[-.01em] text-white mb-1">Halo, <?= e($mahasiswa['username']) ?></h2>
        <p class="text-[.92rem] text-white/85 max-w-[40rem]">
            NIM <?= e($mahasiswa['nim']) ?> &bull; <?= e($mahasiswa['fakultas']) ?> (Angkatan <?= e($mahasiswa['angkatan']) ?>).
        </p>
    </div>
    <a href="<?= url('jadwal_tersedia') ?>" class="<?= btn('secondary') ?>"><?= icon('calendar-days') ?>Lihat Jadwal Konselor</a>
</section>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <?php foreach ([
        ['Total Janji Konseling', $totalJanji, 'calendar-clock'],
        ['Asesmen Diselesaikan', $totalAsesmen, 'clipboard-check'],
        ['Total Sesi Konseling', $totalSesi, 'messages-square'],
    ] as [$label, $value, $iconName]): ?>
    <div class="flex items-center justify-between gap-4 px-6 py-5 bg-white border-[3px] border-brand rounded">
        <div>
            <div class="text-muted text-[.85rem]"><?= e($label) ?></div>
            <div class="font-display text-[2rem] font-bold leading-[1.2] text-brand-dark"><?= e($value) ?></div>
        </div>
        <div class="grid place-items-center w-11 h-11 rounded bg-paper text-brand [&_svg]:h-[1.4rem] [&_svg]:w-[1.4rem]"><?= icon($iconName) ?></div>
    </div>
    <?php endforeach; ?>
</div>

<div class="grid lg:grid-cols-[1.4fr_1fr] gap-5 items-start">
    <!-- Jadwal Konseling Terdekat -->
    <div class="bg-white border border-line rounded p-6">
        <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-line">
            <h3 class="flex items-center gap-2 font-display font-semibold text-base text-brand-dark [&_svg]:text-brand"><?= icon('calendar-check') ?> Jadwal Konseling Terdekat</h3>
            <a href="<?= url('janji') ?>" class="<?= btn('ghost', true) ?>">Lihat Semua</a>
        </div>
        <?php if ($upcoming): ?>
            <div class="bg-paper border border-line rounded p-[1.1rem]">
                <div class="flex items-center justify-between gap-3 mb-2">
                    <strong class="text-[1.05rem] text-brand-dark"><?= e($upcoming['nama_layanan']) ?></strong>
                    <?= badge($upcoming['status_janji']) ?>
                </div>
                <p class="flex items-center gap-[.4rem] text-muted text-[.9rem] mt-[.35rem] [&_svg]:h-4 [&_svg]:w-4"><?= icon('user-check') ?> Konselor: <strong><?= e($upcoming['konselor']) ?></strong> (<?= e($upcoming['spesialisasi']) ?>)</p>
                <p class="flex items-center gap-[.4rem] text-muted text-[.9rem] mt-[.35rem] [&_svg]:h-4 [&_svg]:w-4"><?= icon('calendar') ?> <?= e($upcoming['tanggal']) ?> &bull; <?= e(substr($upcoming['jam_mulai'], 0, 5)) ?> - <?= e(substr($upcoming['jam_selesai'], 0, 5)) ?></p>
                <p class="flex items-center gap-[.4rem] text-muted text-[.9rem] mt-[.35rem]">Metode: <strong><?= e($upcoming['metode_layanan']) ?></strong></p>
            </div>
        <?php else: ?>
            <div class="text-center px-4 py-6 text-muted">
                <div class="grid place-items-center w-12 h-12 mx-auto mb-3 rounded-full bg-paper text-brand"><?= icon('calendar-off') ?></div>
                <p class="mb-2">Belum ada jadwal konseling terdekat.</p>
                <a href="<?= url('jadwal_tersedia') ?>" class="<?= btn('primary', true) ?>">Lihat Jadwal Konselor</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Akses Cepat & Tips MindSpace -->
    <div class="flex flex-col gap-5">
        <div class="bg-white border border-line rounded p-6">
            <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-line">
                <h3 class="flex items-center gap-2 font-display font-semibold text-base text-brand-dark [&_svg]:text-brand"><?= icon('compass') ?> Akses Cepat</h3>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <?php foreach ([
                    [url('jadwal_tersedia'), 'calendar-days', 'Jadwal Konselor'],
                    [url('asesmen'), 'clipboard-check', 'Isi Asesmen'],
                    [url('asesmen', 'riwayat'), 'chart-bar', 'Hasil Asesmen'],
                ] as [$href, $iconName, $label]): ?>
                    <a href="<?= $href ?>" class="flex flex-col items-center gap-[.4rem] px-2 py-4 text-center bg-paper border border-line rounded text-brand-dark font-ui font-medium text-sm hover:bg-brand hover:text-white [&_svg]:h-6 [&_svg]:w-6 [&_svg]:text-brand hover:[&_svg]:text-white"><?= icon($iconName) ?><span><?= $label ?></span></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
