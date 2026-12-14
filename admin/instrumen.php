<?php
// admin/instrumen.php : CRUD instrumen asesmen. Soal tiap instrumen dikelola di soal.php.
//   (kosong) daftar | tambah | ubah&id=.. | hapus&id=.. (POST)
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'admin') { header('Location: ../login.php?sebagai=admin'); exit; }

$aksi = $_GET['aksi'] ?? 'daftar';
if (!in_array($aksi, ['daftar', 'tambah', 'ubah', 'hapus'], true)) $aksi = 'daftar';
$id    = (int) ($_GET['id'] ?? 0);
$error = [];
$form  = ['nama_instrumen' => '', 'tujuan_asesmen' => '', 'jenis_asesmen' => ''];
$jenis_pilihan = ['Skrining Umum', 'Depresi', 'Kecemasan', 'Stres', 'Lainnya'];

// ===== 1. HAPUS =====
if ($aksi === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        mysqli_execute_query($koneksi, "DELETE FROM Instrumen_Asesmen WHERE id_instrumen = ?", [$id]);
        $_SESSION['pesan'] = ['Instrumen berhasil dihapus.', 'ok'];
    } catch (mysqli_sql_exception $e) {
        $kode_error = mysqli_errno($koneksi);   // kode error MySQL (dibaca sebelum rollback)
        if ($kode_error != 1451) throw $e;
        $_SESSION['pesan'] = ['Instrumen tidak dapat dihapus karena masih memiliki soal atau sudah diisi mahasiswa.', 'error'];
    }
    header('Location: instrumen.php');
    exit;
}

// ===== 2. TAMBAH / UBAH =====
if ($aksi === 'ubah') {
    $hasil = mysqli_execute_query($koneksi,
        "SELECT nama_instrumen, tujuan_asesmen, jenis_asesmen FROM Instrumen_Asesmen WHERE id_instrumen = ?", [$id]);
    $form = mysqli_fetch_assoc($hasil);
    if (!$form) {
        $_SESSION['pesan'] = ['Instrumen tidak ditemukan.', 'error'];
        header('Location: instrumen.php');
        exit;
    }
}

if (($aksi === 'tambah' || $aksi === 'ubah') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['nama_instrumen'] = trim($_POST['nama_instrumen'] ?? '');
    $form['tujuan_asesmen'] = trim($_POST['tujuan_asesmen'] ?? '');
    $form['jenis_asesmen']  = trim($_POST['jenis_asesmen'] ?? '');

    if ($form['nama_instrumen'] === '' || mb_strlen($form['nama_instrumen']) > 100) $error[] = 'Nama instrumen wajib diisi (maksimal 100 karakter).';
    if ($form['tujuan_asesmen'] === '' || mb_strlen($form['tujuan_asesmen']) > 255) $error[] = 'Tujuan asesmen wajib diisi (maksimal 255 karakter).';
    if (!in_array($form['jenis_asesmen'], $jenis_pilihan, true)) $error[] = 'Jenis asesmen tidak valid.';

    if (!$error) {
        if ($aksi === 'tambah') {
            mysqli_execute_query($koneksi,
                "INSERT INTO Instrumen_Asesmen (nama_instrumen, tujuan_asesmen, jenis_asesmen) VALUES (?, ?, ?)",
                [$form['nama_instrumen'], $form['tujuan_asesmen'], $form['jenis_asesmen']]);
        } else {
            mysqli_execute_query($koneksi,
                "UPDATE Instrumen_Asesmen SET nama_instrumen = ?, tujuan_asesmen = ?, jenis_asesmen = ? WHERE id_instrumen = ?",
                [$form['nama_instrumen'], $form['tujuan_asesmen'], $form['jenis_asesmen'], $id]);
        }
        $_SESSION['pesan'] = ['Instrumen berhasil disimpan.', 'ok'];
        header('Location: instrumen.php');
        exit;
    }
}

// ===== 3. DAFTAR =====
if ($aksi === 'daftar') {
    $hasil = mysqli_query($koneksi,
        "SELECT i.id_instrumen, i.nama_instrumen, i.jenis_asesmen, i.tujuan_asesmen,
                (SELECT COUNT(*) FROM Soal_Asesmen s WHERE s.id_instrumen = i.id_instrumen) AS jumlah_soal
         FROM Instrumen_Asesmen i
         ORDER BY i.nama_instrumen");
    $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// ===== TAMPILAN =====
$judul = 'Instrumen Asesmen';
include '../layout/atas.php';
?>

<?php if ($aksi === 'daftar') { ?>
    <div class="flex items-center justify-between mb-6">
        <h1 class="judul">Instrumen Asesmen</h1>
        <a href="instrumen.php?aksi=tambah" class="tombol">Tambah Instrumen</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>Nama</th><th>Jenis</th><th>Tujuan</th><th>Jumlah Soal</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $baris) { ?>
                <tr>
                    <td><?= htmlspecialchars($baris['nama_instrumen']) ?></td>
                    <td><?= htmlspecialchars($baris['jenis_asesmen']) ?></td>
                    <td><?= htmlspecialchars($baris['tujuan_asesmen']) ?></td>
                    <td><?= $baris['jumlah_soal'] ?></td>
                    <td>
                        <div class="flex flex-wrap gap-2">
                            <a href="soal.php?id_instrumen=<?= $baris['id_instrumen'] ?>" class="tombol bg-accent text-brand-dark">Kelola Soal</a>
                            <a href="instrumen.php?aksi=ubah&id=<?= $baris['id_instrumen'] ?>" class="tombol bg-warn">Ubah</a>
                            <form method="POST" action="instrumen.php?aksi=hapus&id=<?= $baris['id_instrumen'] ?>" onsubmit="return confirm('Hapus instrumen ini?')">
                                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                                <button type="submit" class="tombol bg-bad">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$daftar) { ?><tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>

<?php } else { ?>
    <div class="kartu max-w-2xl">
        <h1 class="judul mb-4"><?= $aksi === 'tambah' ? 'Tambah' : 'Ubah' ?> Instrumen Asesmen</h1>
        <?php if ($error) { ?>
            <div class="alert alert-error"><ul class="list-disc ml-5"><?php foreach ($error as $pesan_error) { ?><li><?= htmlspecialchars($pesan_error) ?></li><?php } ?></ul></div>
        <?php } ?>
        <form method="POST" action="instrumen.php?aksi=<?= $aksi ?><?= $aksi === 'ubah' ? '&id=' . $id : '' ?>" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <div>
                <label class="label" for="nama_instrumen">Nama Instrumen</label>
                <input class="input" id="nama_instrumen" name="nama_instrumen" maxlength="100" value="<?= htmlspecialchars($form['nama_instrumen']) ?>" required>
            </div>
            <div>
                <label class="label" for="tujuan_asesmen">Tujuan Asesmen</label>
                <textarea class="input" id="tujuan_asesmen" name="tujuan_asesmen" rows="3" maxlength="255" required><?= htmlspecialchars($form['tujuan_asesmen']) ?></textarea>
            </div>
            <div>
                <label class="label" for="jenis_asesmen">Jenis Asesmen</label>
                <select class="input" id="jenis_asesmen" name="jenis_asesmen" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach ($jenis_pilihan as $pilihan) { ?>
                        <option value="<?= $pilihan ?>" <?= $form['jenis_asesmen'] === $pilihan ? 'selected' : '' ?>><?= $pilihan ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="tombol">Simpan</button>
                <a href="instrumen.php" class="tombol bg-neutral">Batal</a>
            </div>
        </form>
    </div>
<?php } ?>
<?php include '../layout/bawah.php'; ?>
