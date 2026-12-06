<?php /* Variabel: $jawaban */ ?>
<div class="card max-w-2xl">
    <h1 class="text-2xl font-semibold"><?= e($jawaban['nama_instrumen']) ?></h1>
    <p class="muted mb-4">
        <?= e($jawaban['tanggal_pengisian']) ?>
        <?php if (auth()['role'] === 'admin'): ?> - <?= e($jawaban['mahasiswa']) ?> (<?= e($jawaban['nim']) ?>)<?php endif; ?>
    </p>

    <div class="stat card mb-4" style="background: var(--bg)">
        <span class="muted">Skor</span><strong><?= (int) $jawaban['skor'] ?></strong>
    </div>
    <p class="mb-4"><?= e($jawaban['interpretasi_hasil']) ?></p>
    <p class="hint mb-6">Hasil ini adalah skrining awal, bukan diagnosis. Konselor dapat membantu Anda memahami hasil ini lebih lanjut.</p>

    <div class="flex gap-2">
        <?php if (auth()['role'] === 'mahasiswa'): ?>
            <a class="btn btn-brand" href="<?= url('jadwal_tersedia') ?>"><?= label_icon('Lihat Jadwal Konselor') ?>Lihat Jadwal Konselor</a>
            <a class="btn btn-gray" href="<?= url('asesmen', 'riwayat') ?>"><?= label_icon('Riwayat') ?>Riwayat</a>
        <?php else: ?>
            <a class="btn btn-gray" href="<?= url('asesmen', 'riwayat') ?>"><?= label_icon('Kembali') ?>Kembali</a>
        <?php endif; ?>
    </div>
</div>
