<?php
// mahasiswa/asesmen.php : mengisi asesmen kesehatan mental.
//   (kosong) daftar instrumen | isi&id_instrumen=.. (form + simpan) | hasil&id=.. (hasil satu pengisian)
// Setiap soal dijawab dengan skala 0-3. Yang disimpan di Jawaban_Asesmen hanya total skor dan interpretasinya.
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'mahasiswa') { header('Location: ../login.php'); exit; }
$id_mahasiswa = $_SESSION['id_profil'];

$aksi = $_GET['aksi'] ?? 'daftar';
if (!in_array($aksi, ['daftar', 'isi', 'hasil'], true)) $aksi = 'daftar';
$id           = (int) ($_GET['id'] ?? 0);             // id_jawaban (hasil)
$id_instrumen = (int) ($_GET['id_instrumen'] ?? 0);   // instrumen yang diisi
$skala  = [0 => 'Tidak pernah', 1 => 'Beberapa kali', 2 => 'Sering', 3 => 'Hampir selalu'];
$error  = [];
$jawaban_lama = [];

// ===== 1. FORM ISI: ambil instrumen & soalnya =====
if ($aksi === 'isi') {
    $hasil     = mysqli_execute_query($koneksi,
        "SELECT id_instrumen, nama_instrumen, tujuan_asesmen FROM Instrumen_Asesmen WHERE id_instrumen = ?", [$id_instrumen]);
    $instrumen = mysqli_fetch_assoc($hasil);

    $hasil = mysqli_execute_query($koneksi,
        "SELECT id_soal, nomor_urut, teks_soal FROM Soal_Asesmen WHERE id_instrumen = ? ORDER BY nomor_urut", [$id_instrumen]);
    $soal = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

    if (!$instrumen || !$soal) {
        $_SESSION['pesan'] = ['Instrumen tidak ditemukan atau belum memiliki soal.', 'error'];
        header('Location: asesmen.php');
        exit;
    }

    // ===== 2. SIMPAN JAWABAN =====
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $kiriman = is_array($_POST['jawaban'] ?? null) ? $_POST['jawaban'] : [];
        $skor = 0;
        foreach ($soal as $butir) {
            $nilai = $kiriman[$butir['id_soal']] ?? null;
            if (!is_string($nilai) || !ctype_digit($nilai) || !isset($skala[(int) $nilai])) {
                $error[] = 'Semua pertanyaan wajib dijawab.';
                break;
            }
            $jawaban_lama[$butir['id_soal']] = $nilai;
            $skor += (int) $nilai;
        }

        if (!$error) {
            // interpretasi dari persentase skor terhadap skor maksimal (ini skrining awal, bukan diagnosis)
            $skor_maks = count($soal) * 3;
            $persen    = round($skor / $skor_maks * 100);
            if ($persen < 25) {
                $tingkat = 'rendah';
                $saran   = 'Kondisi Anda tampak baik. Tetap jaga pola tidur, aktivitas, dan relasi sosial.';
            } elseif ($persen < 50) {
                $tingkat = 'ringan';
                $saran   = 'Ada beberapa keluhan. Perhatikan pola istirahat dan bicarakan dengan orang terdekat bila berlanjut.';
            } elseif ($persen < 75) {
                $tingkat = 'sedang';
                $saran   = 'Keluhan cukup mengganggu. Sebaiknya jadwalkan sesi konseling dengan konselor.';
            } else {
                $tingkat = 'tinggi';
                $saran   = 'Keluhan Anda cukup berat. Segera jadwalkan konseling dan jangan ragu menghubungi orang terdekat atau layanan darurat setempat bila merasa tidak aman.';
            }
            $interpretasi = "Skor $skor dari $skor_maks ($persen%). Tingkat keluhan: $tingkat. $saran";

            mysqli_execute_query($koneksi,
                "INSERT INTO Jawaban_Asesmen (tanggal_pengisian, skor, interpretasi_hasil, id_mahasiswa, id_instrumen)
                 VALUES (CURDATE(), ?, ?, ?, ?)",
                [$skor, $interpretasi, $id_mahasiswa, $id_instrumen]);
            $id_baru = mysqli_insert_id($koneksi);

            $_SESSION['pesan'] = ['Asesmen berhasil dikirim.', 'ok'];
            header('Location: asesmen.php?aksi=hasil&id=' . $id_baru);
            exit;
        }
    }
}

// ===== 3. HASIL: hanya milik mahasiswa yang login =====
if ($aksi === 'hasil') {
    $hasil = mysqli_execute_query($koneksi,
        "SELECT ja.tanggal_pengisian, ja.skor, ja.interpretasi_hasil, i.nama_instrumen
         FROM Jawaban_Asesmen ja
         JOIN Instrumen_Asesmen i ON i.id_instrumen = ja.id_instrumen
         WHERE ja.id_jawaban = ? AND ja.id_mahasiswa = ?",
        [$id, $id_mahasiswa]);
    $jawaban = mysqli_fetch_assoc($hasil);
    if (!$jawaban) {
        $_SESSION['pesan'] = ['Hasil asesmen tidak ditemukan.', 'error'];
        header('Location: riwayat.php');
        exit;
    }
}

// ===== 4. DAFTAR INSTRUMEN (hanya yang sudah punya soal) =====
if ($aksi === 'daftar') {
    $hasil = mysqli_query($koneksi,
        "SELECT i.id_instrumen, i.nama_instrumen, i.jenis_asesmen, i.tujuan_asesmen,
                (SELECT COUNT(*) FROM Soal_Asesmen s WHERE s.id_instrumen = i.id_instrumen) AS jumlah_soal
         FROM Instrumen_Asesmen i
         WHERE EXISTS (SELECT 1 FROM Soal_Asesmen s WHERE s.id_instrumen = i.id_instrumen)
         ORDER BY i.nama_instrumen");
    $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// ===== TAMPILAN =====
$judul = 'Asesmen';
$menu_aktif = 'asesmen.php';
include '../layout/atas.php';
?>

<?php if ($aksi === 'daftar') { ?>
    <h1 class="judul mb-6">Asesmen Kesehatan Mental</h1>
    <div class="overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>Instrumen</th><th>Jenis</th><th>Tujuan</th><th>Jumlah Soal</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $baris) { ?>
                <tr>
                    <td><?= htmlspecialchars($baris['nama_instrumen']) ?></td>
                    <td><?= htmlspecialchars($baris['jenis_asesmen']) ?></td>
                    <td><?= htmlspecialchars($baris['tujuan_asesmen']) ?></td>
                    <td><?= $baris['jumlah_soal'] ?></td>
                    <td><a href="asesmen.php?aksi=isi&id_instrumen=<?= $baris['id_instrumen'] ?>" class="tombol">Isi Asesmen</a></td>
                </tr>
            <?php } ?>
            <?php if (!$daftar) { ?><tr><td colspan="5" class="text-center text-muted">Belum ada asesmen yang tersedia.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>

<?php } elseif ($aksi === 'isi') { ?>
    <div class="kartu mb-6">
        <h1 class="judul"><?= htmlspecialchars($instrumen['nama_instrumen']) ?></h1>
        <p class="text-muted mt-1"><?= htmlspecialchars($instrumen['tujuan_asesmen']) ?></p>
        <p class="text-sm mt-3">Pilih jawaban yang paling menggambarkan kondisi Anda akhir-akhir ini. Tidak ada jawaban benar atau salah, dan hasil ini bukan diagnosis.</p>
    </div>
    <?php if ($error) { ?>
        <div class="alert alert-error"><?= htmlspecialchars(implode(' ', $error)) ?></div>
    <?php } ?>
    <form method="POST" action="asesmen.php?aksi=isi&id_instrumen=<?= $id_instrumen ?>">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <?php foreach ($soal as $butir) { ?>
            <div class="kartu mb-4">
                <p class="font-semibold mb-3"><?= $butir['nomor_urut'] ?>. <?= htmlspecialchars($butir['teks_soal']) ?></p>
                <?php foreach ($skala as $nilai => $label) { ?>
                    <label class="inline-flex items-center gap-[.4rem] px-[.8rem] py-[.4rem] mr-[.4rem] mb-[.4rem] border border-line rounded cursor-pointer hover:border-brand">
                        <input type="radio" required name="jawaban[<?= $butir['id_soal'] ?>]" value="<?= $nilai ?>"
                            <?= ($jawaban_lama[$butir['id_soal']] ?? '') === (string) $nilai ? 'checked' : '' ?>>
                        <?= $label ?>
                    </label>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="flex gap-2">
            <button type="submit" class="tombol">Kirim Jawaban</button>
            <a href="asesmen.php" class="tombol bg-neutral">Batal</a>
        </div>
    </form>

<?php } else { ?>
    <div class="kartu max-w-2xl">
        <h1 class="judul"><?= htmlspecialchars($jawaban['nama_instrumen']) ?></h1>
        <p class="text-muted mb-4"><?= $jawaban['tanggal_pengisian'] ?></p>
        <div class="bg-paper border border-line border-t-[3px] border-t-brand rounded p-6 mb-4">
            <span class="text-muted">Skor</span>
            <strong class="block text-[2rem] font-semibold"><?= $jawaban['skor'] ?></strong>
        </div>
        <p class="mb-4"><?= htmlspecialchars($jawaban['interpretasi_hasil']) ?></p>
        <p class="text-[.8rem] text-muted mb-6">Hasil ini adalah skrining awal, bukan diagnosis. Konselor dapat membantu Anda memahami hasil ini lebih lanjut.</p>
        <div class="flex gap-2">
            <a href="jadwal.php" class="tombol">Lihat Jadwal Konselor</a>
            <a href="riwayat.php" class="tombol bg-neutral">Riwayat</a>
        </div>
    </div>
<?php } ?>
<?php include '../layout/bawah.php'; ?>
