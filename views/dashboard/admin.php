<?php /* Variabel: $totalMahasiswa, $totalKonselor, $totalLayanan, $totalJanji, $monthlyStats, $statusSummary, $recentActivity */ ?>
<section class="welcome-banner">
    <div>
        <h2>Dashboard Administrator MindSpace</h2>
        <p>Pantau statistik sistem, kelola pengguna, layanan konseling, instrumen asesmen, dan aktivitas administratif secara terpusat.</p>
    </div>
    <a href="<?= url('janji') ?>" class="btn btn-secondary"><?= icon('activity') ?>Monitoring Konseling</a>
</section>

<div class="stats-grid">
    <div class="stat-card">
        <div><div class="stat-label">Total Mahasiswa</div><div class="stat-value"><?= e($totalMahasiswa) ?></div></div>
        <div class="stat-icon"><?= icon('graduation-cap') ?></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Total Konselor</div><div class="stat-value"><?= e($totalKonselor) ?></div></div>
        <div class="stat-icon"><?= icon('user-check') ?></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Total Layanan</div><div class="stat-value"><?= e($totalLayanan) ?></div></div>
        <div class="stat-icon"><?= icon('layers') ?></div>
    </div>
    <div class="stat-card">
        <div><div class="stat-label">Total Janji Konseling</div><div class="stat-value"><?= e($totalJanji) ?></div></div>
        <div class="stat-icon"><?= icon('calendar-check') ?></div>
    </div>
</div>

<div class="dashboard-grid mb-3">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?= icon('chart-bar') ?> Aktivitas Konseling per Periode (6 Bulan Terakhir)</h3>
        </div>
        <?php $maxMonthly = max(array_column($monthlyStats, 'total')) ?: 0; ?>
        <?php if ($maxMonthly > 0): ?>
            <div class="bar-chart">
                <?php foreach ($monthlyStats as $ms): ?>
                    <div>
                        <div class="bar-row-head"><span><?= e($ms['bulan']) ?></span><span><?= e($ms['total']) ?> Janji</span></div>
                        <div class="bar-track"><div class="bar-fill" style="width: <?= round($ms['total'] / $maxMonthly * 100) ?>%;"></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><p>Belum ada data janji konseling pada periode 6 bulan terakhir.</p></div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?= icon('chart-pie') ?> Ringkasan Status Janji</h3>
        </div>
        <?php if ($statusSummary): ?>
            <?php $maxStatus = max(array_column($statusSummary, 'total')) ?: 1; ?>
            <div class="bar-chart">
                <?php foreach ($statusSummary as $ss): ?>
                    <div>
                        <div class="bar-row-head"><span style="text-transform: capitalize;"><?= e($ss['status_janji']) ?></span><span><?= e($ss['total']) ?></span></div>
                        <div class="bar-track"><div class="bar-fill sage" style="width: <?= round($ss['total'] / $maxStatus * 100) ?>%;"></div></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><p>Belum ada data status janji.</p></div>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><?= icon('clock') ?> Aktivitas Janji Konseling Terbaru</h3>
        <a href="<?= url('janji') ?>" class="btn btn-sm btn-ghost">Lihat Monitoring Lengkap</a>
    </div>
    <?php if ($recentActivity): ?>
        <div class="table-responsive">
            <table class="ms-table">
                <thead>
                    <tr><th>Tanggal</th><th>Mahasiswa</th><th>Konselor</th><th>Layanan</th><th>Status Janji</th><th>Status Sesi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recentActivity as $ra): ?>
                        <tr>
                            <td><?= e($ra['tanggal']) ?></td>
                            <td><?= e($ra['mahasiswa']) ?> <small class="text-muted">(<?= e($ra['nim']) ?>)</small></td>
                            <td><?= e($ra['konselor']) ?></td>
                            <td><?= e($ra['nama_layanan']) ?></td>
                            <td><?= badge($ra['status_janji']) ?></td>
                            <td><?= $ra['status_sesi'] ? badge($ra['status_sesi']) : '<span class="text-muted">Belum ada sesi</span>' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state"><p>Belum ada aktivitas konseling di database.</p></div>
    <?php endif; ?>
</div>
