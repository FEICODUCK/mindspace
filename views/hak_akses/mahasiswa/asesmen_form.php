<?php /* Variabel: $instrumen, $soal, $old (jawaban sebelumnya), $errors */ ?>
<div class="bg-white border border-line rounded p-6 mb-6">
    <h1 class="font-display text-2xl font-semibold tracking-[-.01em]"><?= e($instrumen['nama_instrumen']) ?></h1>
    <p class="text-muted mt-1"><?= e($instrumen['tujuan_asesmen']) ?></p>
    <p class="text-sm mt-3">Pilih jawaban yang paling menggambarkan kondisi Anda akhir-akhir ini. Tidak ada jawaban benar atau salah, dan hasil ini bukan diagnosis.</p>
</div>

<?php if ($errors): ?>
    <div class="rounded px-4 py-3 mb-4 bg-[#fdeceb] text-[#9b2c2c]"><?= e(implode(' ', $errors)) ?></div>
<?php endif; ?>

<form method="POST" action="<?= url('asesmen', 'kirim', ['id' => $instrumen['id_instrumen']]) ?>">
    <?= csrf_field() ?>
    <?php foreach ($soal as $item): ?>
        <div class="bg-white border border-line rounded p-6 mb-4">
            <p class="font-semibold mb-3"><?= (int) $item['nomor_urut'] ?>. <?= e($item['teks_soal']) ?></p>
            <?php foreach (Jawaban::SKALA as $nilai => $label): ?>
                <label class="inline-flex items-center gap-[.4rem] px-[.8rem] py-[.4rem] mr-[.4rem] mb-[.4rem] border border-line rounded cursor-pointer hover:border-brand">
                    <input type="radio" required name="jawaban[<?= e($item['id_soal']) ?>]" value="<?= $nilai ?>"
                        <?= (string) ($old[$item['id_soal']] ?? '') === (string) $nilai ? 'checked' : '' ?>>
                    <?= e($label) ?>
                </label>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <div class="flex gap-2">
        <button type="submit" class="<?= btn('brand') ?>"><?= label_icon('Kirim Jawaban') ?>Kirim Jawaban</button>
        <a class="<?= btn('gray') ?>" href="<?= url('asesmen') ?>"><?= label_icon('Batal') ?>Batal</a>
    </div>
</form>
