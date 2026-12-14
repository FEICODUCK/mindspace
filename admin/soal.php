<?php
// admin/soal.php : CRUD soal milik satu instrumen. Alamat: soal.php?id_instrumen=..
//   (kosong) daftar | tambah | ubah&id=.. | hapus&id=.. (POST)
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'admin') { header('Location: ../login.php?sebagai=admin'); exit; }

$menu_aktif = 'instrumen.php';   // soal adalah bagian dari menu Instrumen Asesmen

$aksi = $_GET['aksi'] ?? 'daftar';
if (!in_array($aksi, ['daftar', 'tambah', 'ubah', 'hapus'], true)) $aksi = 'daftar';
$id           = (int) ($_GET['id'] ?? 0);
$id_instrumen = (int) ($_GET['id_instrumen'] ?? 0);
$error = [];

// instrumen induk harus ada
$hasil    = mysqli_execute_query($koneksi, "SELECT id_instrumen, nama_instrumen FROM Instrumen_Asesmen WHERE id_instrumen = ?", [$id_instrumen]);
$instrumen = mysqli_fetch_assoc($hasil);
if (!$instrumen) {
    $_SESSION['pesan'] = ['Instrumen tidak ditemukan.', 'error'];
    header('Location: instrumen.php');
    exit;
}

// nomor urut berikutnya sebagai isian awal
$hasil = mysqli_execute_query($koneksi, "SELECT COUNT(*) + 1 AS berikutnya FROM Soal_Asesmen WHERE id_instrumen = ?", [$id_instrumen]);
$form  = ['nomor_urut' => mysqli_fetch_assoc($hasil)['berikutnya'], 'teks_soal' => ''];

// ===== 1. HAPUS =====
if ($aksi === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_execute_query($koneksi, "DELETE FROM Soal_Asesmen WHERE id_soal = ? AND id_instrumen = ?", [$id, $id_instrumen]);
    $_SESSION['pesan'] = ['Soal berhasil dihapus.', 'ok'];
    header('Location: soal.php?id_instrumen=' . $id_instrumen);
    exit;
}

// ===== 2. TAMBAH / UBAH =====
if ($aksi === 'ubah') {
    $hasil = mysqli_execute_query($koneksi,
        "SELECT nomor_urut, teks_soal FROM Soal_Asesmen WHERE id_soal = ? AND id_instrumen = ?", [$id, $id_instrumen]);
    $form = mysqli_fetch_assoc($hasil);
    if (!$form) {
        $_SESSION['pesan'] = ['Soal tidak ditemukan.', 'error'];
        header('Location: soal.php?id_instrumen=' . $id_instrumen);
        exit;
    }
}

if (($aksi === 'tambah' || $aksi === 'ubah') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['nomor_urut'] = trim($_POST['nomor_urut'] ?? '');
    $form['teks_soal']  = trim($_POST['teks_soal'] ?? '');

    if (!ctype_digit($form['nomor_urut']) || $form['nomor_urut'] < 1) $error[] = 'Nomor urut harus berupa angka minimal 1.';
    if ($form['teks_soal'] === '' || mb_strlen($form['teks_soal']) > 255) $error[] = 'Teks soal wajib diisi (maksimal 255 karakter).';

    if (!$error) {
        if ($aksi === 'tambah') {
            mysqli_execute_query($koneksi,
                "INSERT INTO Soal_Asesmen (nomor_urut, teks_soal, id_instrumen) VALUES (?, ?, ?)",
                [$form['nomor_urut'], $form['teks_soal'], $id_instrumen]);
        } else {
            mysqli_execute_query($koneksi,
                "UPDATE Soal_Asesmen SET nomor_urut = ?, teks_soal = ? WHERE id_soal = ? AND id_instrumen = ?",
                [$form['nomor_urut'], $form['teks_soal'], $id, $id_instrumen]);
        }
        $_SESSION['pesan'] = ['Soal berhasil disimpan.', 'ok'];
        header('Location: soal.php?id_instrumen=' . $id_instrumen);
        exit;
    }
}

// ===== 3. DAFTAR =====
if ($aksi === 'daftar') {
    $hasil = mysqli_execute_query($koneksi,
        "SELECT id_soal, nomor_urut, teks_soal FROM Soal_Asesmen WHERE id_instrumen = ? ORDER BY nomor_urut",
        [$id_instrumen]);
    $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// ===== TAMPILAN =====
$judul = 'Soal: ' . $instrumen['nama_instrumen'];
include '../layout/atas.php';
?>

<?php if ($aksi === 'daftar') { ?>
    <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
        <h1 class="judul">Soal: <?= htmlspecialchars($instrumen['nama_instrumen']) ?></h1>
        <div class="flex gap-2">
            <a href="instrumen.php" class="tombol bg-neutral">Kembali ke Instrumen</a>
            <a href="soal.php?id_instrumen=<?= $id_instrumen ?>&aksi=tambah" class="tombol">Tambah Soal</a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>No</th><th>Teks Soal</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $baris) { ?>
                <tr>
                    <td><?= $baris['nomor_urut'] ?></td>
                    <td><?= htmlspecialchars($baris['teks_soal']) ?></td>
                    <td>
                        <div class="flex gap-2">
                            <a href="soal.php?id_instrumen=<?= $id_instrumen ?>&aksi=ubah&id=<?= $baris['id_soal'] ?>" class="tombol bg-warn">Ubah</a>
                            <form method="POST" action="soal.php?id_instrumen=<?= $id_instrumen ?>&aksi=hapus&id=<?= $baris['id_soal'] ?>" onsubmit="return confirm('Hapus soal ini?')">
                                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                                <button type="submit" class="tombol bg-bad">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$daftar) { ?><tr><td colspan="3" class="text-center text-muted">Belum ada soal.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>

<?php } else { ?>
    <div class="kartu max-w-2xl">
        <h1 class="judul mb-4"><?= $aksi === 'tambah' ? 'Tambah' : 'Ubah' ?> Soal</h1>
        <?php if ($error) { ?>
            <div class="alert alert-error"><ul class="list-disc ml-5"><?php foreach ($error as $pesan_error) { ?><li><?= htmlspecialchars($pesan_error) ?></li><?php } ?></ul></div>
        <?php } ?>
        <form method="POST" action="soal.php?id_instrumen=<?= $id_instrumen ?>&aksi=<?= $aksi ?><?= $aksi === 'ubah' ? '&id=' . $id : '' ?>" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <div>
                <label class="label" for="nomor_urut">Nomor Urut</label>
                <input class="input" id="nomor_urut" name="nomor_urut" type="number" min="1" value="<?= htmlspecialchars($form['nomor_urut']) ?>" required>
            </div>
            <div>
                <label class="label" for="teks_soal">Teks Soal</label>
                <textarea class="input" id="teks_soal" name="teks_soal" rows="3" maxlength="255" required><?= htmlspecialchars($form['teks_soal']) ?></textarea>
                <p class="bantuan">Mahasiswa menjawab dengan skala 0 (tidak pernah) sampai 3 (hampir selalu).</p>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="tombol">Simpan</button>
                <a href="soal.php?id_instrumen=<?= $id_instrumen ?>" class="tombol bg-neutral">Batal</a>
            </div>
        </form>
    </div>
<?php } ?>
<?php include '../layout/bawah.php'; ?>
