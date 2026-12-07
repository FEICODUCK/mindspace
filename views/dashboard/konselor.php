<?php /* Variabel: $konselor, $jadwalHariIni, $totalJanji, $sesiSelesai, $upcoming, $aktivitas */ ?>
<section class="flex flex-col items-start md:flex-row md:items-center justify-between gap-6 mb-6 px-8 py-7 bg-brand text-white rounded">
    <div>
        <h2 class="font-display text-2xl font-bold tracking-[-.01em] text-white mb-1">Selamat Datang, <?= e($konselor['username']) ?></h2>
        <p class="text-[.92rem] text-white/85 max-w-[40rem]">
            Spesialisasi: <?= e($konselor['spesialisasi']) ?> &bull; Izin Praktik: <?= e($konselor['nomor_izin_praktik']) ?>.
            Kelola jadwal konseling, janji mahasiswa, sesi, dan catatan rahasia Anda di sini.
        </p>
    </div>
    <a href="<?= url('jadwal') ?>" class="<?= btn('secondary') ?>"><?= icon('calendar-plus') ?>Kelola Jadwal</a>
</section>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <?php foreach ([
        ['Jadwal Hari Ini', $jadwalHariIni, 'calendar-days'],
        ['Total Janji Masuk', $totalJanji, 'inbox'],
        ['Sesi Selesai', $sesiSelesai, 'circle-check'],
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
    <div class="bg-white border border-line rounded p-6">
        <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-line">
            <h3 class="flex items-center gap-2 font-display font-semibold text-base text-brand-dark [&_svg]:text-brand"><?= icon('clock') ?> Jadwal Konseling Terdekat</h3>
            <a href="<?= url('janji') ?>" class="<?= btn('ghost', true) ?>">Lihat Daftar Janji</a>
        </div>
        <?php if ($upcoming): ?>
            <div class="bg-paper border border-line rounded p-[1.1rem]">
                <div class="flex items-center justify-between gap-3 mb-2">
                    <strong class="text-[1.05rem] text-brand-dark"><?= e($upcoming['mahasiswa']) ?> (NIM: <?= e($upcoming['nim']) ?>)</strong>
                    <?= badge($upcoming['status_janji']) ?>
                </div>
                <p class="flex items-center gap-[.4rem] text-muted text-[.9rem] mt-[.35rem]">Layanan: <strong><?= e($upcoming['nama_layanan']) ?></strong></p>
                <p class="flex items-center gap-[.4rem] text-muted text-[.9rem] mt-[.35rem]">Waktu: <?= e($upcoming['tanggal']) ?> &bull; <?= e(substr($upcoming['jam_mulai'], 0, 5)) ?> - <?= e(substr($upcoming['jam_selesai'], 0, 5)) ?></p>
                <p class="flex items-center gap-[.4rem] text-muted text-[.9rem] mt-[.35rem]">Keluhan awal: <?= e($upcoming['keluhan_awal']) ?></p>
            </div>
        <?php else: ?>
            <div class="text-center px-4 py-6 text-muted">
                <div class="grid place-items-center w-12 h-12 mx-auto mb-3 rounded-full bg-paper text-brand"><?= icon('calendar-off') ?></div>
                <p>Belum ada janji konseling aktif yang akan datang.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white border border-line rounded p-6">
        <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-line">
            <h3 class="flex items-center gap-2 font-display font-semibold text-base text-brand-dark [&_svg]:text-brand"><?= icon('activity') ?> Aktivitas Konseling Terbaru</h3>
        </div>
        <?php if ($aktivitas): ?>
            <div class="flex flex-col gap-3">
                <?php foreach ($aktivitas as $akt): ?>
                    <div class="flex items-center justify-between gap-3 pb-3 border-b border-line last:border-0 last:pb-0">
                        <div>
                            <strong class="text-[.92rem]"><?= e($akt['mahasiswa']) ?></strong>
                            <div class="text-muted text-[.82rem]"><?= e($akt['nama_layanan']) ?> &bull; <?= e($akt['tanggal']) ?></div>
                        </div>
                        <?= badge($akt['status_janji']) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center px-4 py-6 text-muted"><p>Belum ada aktivitas janji konseling.</p></div>
        <?php endif; ?>
    </div>
</div>
