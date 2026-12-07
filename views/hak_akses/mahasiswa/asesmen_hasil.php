<?php /* Variabel: $jawaban */ ?>
<div class="bg-white border border-line rounded p-6 max-w-2xl">
    <h1 class="font-display text-2xl font-semibold tracking-[-.01em]"><?= e($jawaban['nama_instrumen']) ?></h1>
    <p class="text-muted mb-4">
        <?= e($jawaban['tanggal_pengisian']) ?>
        <?php if (auth()['role'] === 'admin'): ?> - <?= e($jawaban['mahasiswa']) ?> (<?= e($jawaban['nim']) ?>)<?php endif; ?>
    </p>

    <div class="bg-paper border border-line border-t-[3px] border-t-brand rounded p-6 mb-4">
        <span class="text-muted">Skor</span><strong class="block text-[2rem] font-semibold"><?= (int) $jawaban['skor'] ?></strong>
    </div>
    <p class="mb-4"><?= e($jawaban['interpretasi_hasil']) ?></p>
    <p class="text-[.8rem] text-muted mt-[.2rem] mb-6">Hasil ini adalah skrining awal, bukan diagnosis. Konselor dapat membantu Anda memahami hasil ini lebih lanjut.</p>

    <div class="flex gap-2">
        <?php if (auth()['role'] === 'mahasiswa'): ?>
            <a class="<?= btn('brand') ?>" href="<?= url('jadwal_tersedia') ?>"><?= label_icon('Lihat Jadwal Konselor') ?>Lihat Jadwal Konselor</a>
            <a class="<?= btn('gray') ?>" href="<?= url('asesmen', 'riwayat') ?>"><?= label_icon('Riwayat') ?>Riwayat</a>
        <?php else: ?>
            <a class="<?= btn('gray') ?>" href="<?= url('asesmen', 'riwayat') ?>"><?= label_icon('Kembali') ?>Kembali</a>
        <?php endif; ?>
    </div>
</div>
