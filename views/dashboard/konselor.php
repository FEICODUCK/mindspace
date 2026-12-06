<?php /* Variabel: $konselor, $jadwalHariIni, $totalJanji, $sesiSelesai, $upcoming, $aktivitas */ ?>
<section class="welcome-banner">
    <div>
        <h2>Selamat Datang, <?= e($konselor['username']) ?></h2>
        <p>
            Spesialisasi: <?= e($konselor['spesialisasi']) ?> &bull; Izin Praktik: <?= e($konselor['nomor_izin_praktik']) ?>.
            Kelola jadwal konseling, janji mahasiswa, sesi, dan catatan rahasia Anda di sini.
        </p>
    </div>
    <a href="<?= url('jadwal') ?>" class="btn btn-secondary"><?= icon('calendar-plus') ?>Kelola Jadwal</a>
</section>

<div class="stats-grid-3">
    <div class="stat-card">
        <div><div class="stat-label">Jadwal Hari Ini</div><div class="stat-value"><?= e($jadwalHariIni) ?></div></div>
        <div class="stat-icon"><?= icon('calendar-days') ?></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Total Janji Masuk</div><div class="stat-value"><?= e($totalJanji) ?></div></div>
        <div class="stat-icon"><?= icon('inbox') ?></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Sesi Selesai</div><div class="stat-value"><?= e($sesiSelesai) ?></div></div>
        <div class="stat-icon"><?= icon('circle-check') ?></div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?= icon('clock') ?> Jadwal Konseling Terdekat</h3>
            <a href="<?= url('janji') ?>" class="btn btn-sm btn-ghost">Lihat Daftar Janji</a>
        </div>
        <?php if ($upcoming): ?>
            <div class="highlight-box">
                <div class="flex-between mb-2">
                    <strong class="title"><?= e($upcoming['mahasiswa']) ?> (NIM: <?= e($upcoming['nim']) ?>)</strong>
                    <?= badge($upcoming['status_janji']) ?>
                </div>
                <p class="meta-line">Layanan: <strong><?= e($upcoming['nama_layanan']) ?></strong></p>
                <p class="meta-line">Waktu: <?= e($upcoming['tanggal']) ?> &bull; <?= e(substr($upcoming['jam_mulai'], 0, 5)) ?> - <?= e(substr($upcoming['jam_selesai'], 0, 5)) ?></p>
                <p class="meta-line">Keluhan awal: <?= e($upcoming['keluhan_awal']) ?></p>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="icon-box"><?= icon('calendar-off') ?></div>
                <p>Belum ada janji konseling aktif yang akan datang.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?= icon('activity') ?> Aktivitas Konseling Terbaru</h3>
        </div>
        <?php if ($aktivitas): ?>
            <div class="activity-list">
                <?php foreach ($aktivitas as $akt): ?>
                    <div class="activity-item">
                        <div>
                            <strong style="font-size: .92rem;"><?= e($akt['mahasiswa']) ?></strong>
                            <div class="text-muted" style="font-size: .82rem;"><?= e($akt['nama_layanan']) ?> &bull; <?= e($akt['tanggal']) ?></div>
                        </div>
                        <?= badge($akt['status_janji']) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><p>Belum ada aktivitas janji konseling.</p></div>
        <?php endif; ?>
    </div>
</div>
