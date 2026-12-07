<?php /* Variabel: $totalMahasiswa, $totalKonselor, $totalLayanan, $totalJanji, $monthlyStats, $statusSummary, $recentActivity */ ?>
<section class="flex flex-col items-start md:flex-row md:items-center justify-between gap-6 mb-6 px-8 py-7 bg-brand text-white rounded">
    <div>
        <h2 class="font-display text-2xl font-bold tracking-[-.01em] text-white mb-1">Dashboard Administrator MindSpace</h2>
        <p class="text-[.92rem] text-white/85 max-w-[40rem]">Pantau statistik sistem, kelola pengguna, layanan konseling, instrumen asesmen, dan aktivitas administratif secara terpusat.</p>
    </div>
    <a href="<?= url('janji') ?>" class="<?= btn('secondary') ?>"><?= icon('activity') ?>Monitoring Konseling</a>
</section>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <?php foreach ([
        ['Total Mahasiswa', $totalMahasiswa, 'graduation-cap'],
        ['Total Konselor', $totalKonselor, 'user-check'],
        ['Total Layanan', $totalLayanan, 'layers'],
        ['Total Janji Konseling', $totalJanji, 'calendar-check'],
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

<div class="grid lg:grid-cols-[1.4fr_1fr] gap-5 items-start mb-6">
    <div class="bg-white border border-line rounded p-6">
        <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-line">
            <h3 class="flex items-center gap-2 font-display font-semibold text-base text-brand-dark [&_svg]:text-brand"><?= icon('chart-bar') ?> Aktivitas Konseling per Periode (6 Bulan Terakhir)</h3>
        </div>
        <?php $maxMonthly = max(array_column($monthlyStats, 'total')) ?: 0; ?>
        <?php if ($maxMonthly > 0): ?>
            <div class="flex flex-col gap-[.9rem]">
                <?php foreach ($monthlyStats as $ms): ?>
                    <div>
                        <div class="flex justify-between text-[.85rem] mb-1"><span><?= e($ms['bulan']) ?></span><span><?= e($ms['total']) ?> Janji</span></div>
                        <div class="h-[.6rem] bg-paper rounded-full overflow-hidden"><div class="h-full bg-brand rounded-full" style="width: <?= round($ms['total'] / $maxMonthly * 100) ?>%;"></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center px-4 py-6 text-muted"><p>Belum ada data janji konseling pada periode 6 bulan terakhir.</p></div>
        <?php endif; ?>
    </div>

    <div class="bg-white border border-line rounded p-6">
        <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-line">
            <h3 class="flex items-center gap-2 font-display font-semibold text-base text-brand-dark [&_svg]:text-brand"><?= icon('chart-pie') ?> Ringkasan Status Janji</h3>
        </div>
        <?php if ($statusSummary): ?>
            <?php $maxStatus = max(array_column($statusSummary, 'total')) ?: 1; ?>
            <div class="flex flex-col gap-[.9rem]">
                <?php foreach ($statusSummary as $ss): ?>
                    <div>
                        <div class="flex justify-between text-[.85rem] mb-1"><span class="capitalize"><?= e($ss['status_janji']) ?></span><span><?= e($ss['total']) ?></span></div>
                        <div class="h-[.6rem] bg-paper rounded-full overflow-hidden"><div class="h-full bg-accent rounded-full" style="width: <?= round($ss['total'] / $maxStatus * 100) ?>%;"></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center px-4 py-6 text-muted"><p>Belum ada data status janji.</p></div>
        <?php endif; ?>
    </div>
</div>

<div class="bg-white border border-line rounded p-6">
    <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-line">
        <h3 class="flex items-center gap-2 font-display font-semibold text-base text-brand-dark [&_svg]:text-brand"><?= icon('clock') ?> Aktivitas Janji Konseling Terbaru</h3>
        <a href="<?= url('janji') ?>" class="<?= btn('ghost', true) ?>">Lihat Monitoring Lengkap</a>
    </div>
    <?php if ($recentActivity): ?>
        <?php $th = 'text-left px-[.8rem] py-[.7rem] bg-paper text-brand-dark font-semibold text-[.8rem] border-b border-line-strong'; $td = 'px-[.8rem] py-[.7rem] border-b border-line align-top'; ?>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-[.9rem]">
                <thead>
                    <tr>
                        <?php foreach (['Tanggal', 'Mahasiswa', 'Konselor', 'Layanan', 'Status Janji', 'Status Sesi'] as $head): ?><th class="<?= $th ?>"><?= $head ?></th><?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentActivity as $ra): ?>
                        <tr>
                            <td class="<?= $td ?>"><?= e($ra['tanggal']) ?></td>
                            <td class="<?= $td ?>"><?= e($ra['mahasiswa']) ?> <small class="text-muted">(<?= e($ra['nim']) ?>)</small></td>
                            <td class="<?= $td ?>"><?= e($ra['konselor']) ?></td>
                            <td class="<?= $td ?>"><?= e($ra['nama_layanan']) ?></td>
                            <td class="<?= $td ?>"><?= badge($ra['status_janji']) ?></td>
                            <td class="<?= $td ?>"><?= $ra['status_sesi'] ? badge($ra['status_sesi']) : '<span class="text-muted">Belum ada sesi</span>' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center px-4 py-6 text-muted"><p>Belum ada aktivitas konseling di database.</p></div>
    <?php endif; ?>
</div>
