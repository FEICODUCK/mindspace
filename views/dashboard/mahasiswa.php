<?php /* Variabel: $mahasiswa, $totalJanji, $totalAsesmen, $totalSesi, $upcoming */ ?>
<section class="welcome-banner">
    <div>
        <h2>Halo, <?= e($mahasiswa['username']) ?></h2>
        <p>
            NIM <?= e($mahasiswa['nim']) ?> &bull; <?= e($mahasiswa['fakultas']) ?> (Angkatan <?= e($mahasiswa['angkatan']) ?>).
            Ruang aman untuk memantau jadwal konseling dan kesejahteraan mental Anda.
        </p>
    </div>
    <a href="<?= url('jadwal_tersedia') ?>" class="btn btn-secondary"><?= icon('calendar-days') ?>Lihat Jadwal Konselor</a>
</section>

<div class="stats-grid-3">
    <div class="stat-card">
        <div><div class="stat-label">Total Janji Konseling</div><div class="stat-value"><?= e($totalJanji) ?></div></div>
        <div class="stat-icon"><?= icon('calendar-clock') ?></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Asesmen Diselesaikan</div><div class="stat-value"><?= e($totalAsesmen) ?></div></div>
        <div class="stat-icon"><?= icon('clipboard-check') ?></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Total Sesi Konseling</div><div class="stat-value"><?= e($totalSesi) ?></div></div>
        <div class="stat-icon"><?= icon('messages-square') ?></div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Jadwal Konseling Terdekat -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?= icon('calendar-check') ?> Jadwal Konseling Terdekat</h3>
            <a href="<?= url('janji') ?>" class="btn btn-sm btn-ghost">Lihat Semua</a>
        </div>
        <?php if ($upcoming): ?>
            <div class="highlight-box">
                <div class="flex-between mb-2">
                    <strong class="title"><?= e($upcoming['nama_layanan']) ?></strong>
                    <?= badge($upcoming['status_janji']) ?>
                </div>
                <p class="meta-line"><?= icon('user-check') ?> Konselor: <strong><?= e($upcoming['konselor']) ?></strong> (<?= e($upcoming['spesialisasi']) ?>)</p>
                <p class="meta-line"><?= icon('calendar') ?> <?= e($upcoming['tanggal']) ?> &bull; <?= e(substr($upcoming['jam_mulai'], 0, 5)) ?> - <?= e(substr($upcoming['jam_selesai'], 0, 5)) ?></p>
                <p class="meta-line">Metode: <strong><?= e($upcoming['metode_layanan']) ?></strong></p>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="icon-box"><?= icon('calendar-off') ?></div>
                <p class="mb-2">Belum ada jadwal konseling terdekat.</p>
                <a href="<?= url('jadwal_tersedia') ?>" class="btn btn-primary btn-sm">Lihat Jadwal Konselor</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Akses Cepat & Tips MindSpace -->
    <div class="stack">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><?= icon('compass') ?> Akses Cepat</h3>
            </div>
            <div class="quick-access-grid">
                <a href="<?= url('jadwal_tersedia') ?>" class="quick-tile"><?= icon('calendar-days') ?><span>Jadwal Konselor</span></a>
                <a href="<?= url('asesmen') ?>" class="quick-tile"><?= icon('clipboard-check') ?><span>Isi Asesmen</span></a>
                <a href="<?= url('asesmen', 'riwayat') ?>" class="quick-tile"><?= icon('chart-bar') ?><span>Hasil Asesmen</span></a>
            </div>
        </div>

        <div class="card tips-card">
            <div class="card-header">
                <h3 class="card-title"><?= icon('sprout') ?> Informasi &amp; Tips MindSpace</h3>
            </div>
            <p class="text-muted mb-2" style="font-size: .9rem;">
                Mengambil jeda sejenak di tengah kepadatan kuliah adalah bagian dari menjaga kesehatan diri. Jangan ragu menjadwalkan sesi konseling bila Anda membutuhkan ruang bercerita yang aman.
            </p>
            <p class="text-muted" style="font-size: .85rem;">
                <strong>Privasi terjaga:</strong> Catatan sesi hanya dapat dibaca oleh konselor yang menangani Anda.
            </p>
        </div>
    </div>
</div>
