<?php
// admin/layanan.php : CRUD layanan konseling (mis. Reguler, Premium).
//   (kosong) daftar | tambah | ubah&id=.. | hapus&id=.. (POST)
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'admin') { header('Location: ../login.php?sebagai=admin'); exit; }

$aksi = $_GET['aksi'] ?? 'daftar';
if (!in_array($aksi, ['daftar', 'tambah', 'ubah', 'hapus'], true)) $aksi = 'daftar';
$id    = (int) ($_GET['id'] ?? 0);
$error = [];
$form  = ['nama_layanan' => '', 'durasi_menit' => '60'];

// ===== 1. HAPUS =====
if ($aksi === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        mysqli_execute_query($koneksi, "DELETE FROM Layanan WHERE id_layanan = ?", [$id]);
        $_SESSION['pesan'] = ['Layanan berhasil dihapus.', 'ok'];
    } catch (mysqli_sql_exception $e) {
        $kode_error = mysqli_errno($koneksi);   // kode error MySQL (dibaca sebelum rollback)
        if ($kode_error != 1451) throw $e;
        $_SESSION['pesan'] = ['Layanan tidak dapat dihapus karena sudah dipakai pada janji konseling.', 'error'];
    }
    header('Location: layanan.php');
    exit;
}

// ===== 2. TAMBAH / UBAH =====
if ($aksi === 'ubah') {
    $hasil = mysqli_execute_query($koneksi, "SELECT nama_layanan, durasi_menit FROM Layanan WHERE id_layanan = ?", [$id]);
    $form  = mysqli_fetch_assoc($hasil);
    if (!$form) {
        $_SESSION['pesan'] = ['Layanan tidak ditemukan.', 'error'];
        header('Location: layanan.php');
        exit;
    }
}

if (($aksi === 'tambah' || $aksi === 'ubah') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['nama_layanan'] = trim($_POST['nama_layanan'] ?? '');
    $form['durasi_menit'] = trim($_POST['durasi_menit'] ?? '');

    if ($form['nama_layanan'] === '' || mb_strlen($form['nama_layanan']) > 50) $error[] = 'Nama layanan wajib diisi (maksimal 50 karakter).';
    if (!ctype_digit($form['durasi_menit']) || $form['durasi_menit'] < 5 || $form['durasi_menit'] > 480) $error[] = 'Durasi harus berupa angka 5 sampai 480 menit.';

    if (!$error) {
        if ($aksi === 'tambah') {
            mysqli_execute_query($koneksi,
                "INSERT INTO Layanan (nama_layanan, durasi_menit) VALUES (?, ?)",
                [$form['nama_layanan'], $form['durasi_menit']]);
        } else {
            mysqli_execute_query($koneksi,
                "UPDATE Layanan SET nama_layanan = ?, durasi_menit = ? WHERE id_layanan = ?",
                [$form['nama_layanan'], $form['durasi_menit'], $id]);
        }
        $_SESSION['pesan'] = ['Layanan berhasil disimpan.', 'ok'];
        header('Location: layanan.php');
        exit;
    }
}

// ===== 3. DAFTAR =====
if ($aksi === 'daftar') {
    $hasil  = mysqli_query($koneksi, "SELECT id_layanan, nama_layanan, durasi_menit FROM Layanan ORDER BY nama_layanan");
    $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// ===== TAMPILAN =====
$judul = 'Layanan';
include '../layout/atas.php';
?>

<?php if ($aksi === 'daftar') { ?>
    <div class="flex items-center justify-between mb-6">
        <h1 class="judul">Layanan</h1>
        <a href="layanan.php?aksi=tambah" class="tombol">Tambah Layanan</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>Nama Layanan</th><th>Durasi (menit)</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $baris) { ?>
                <tr>
                    <td><?= htmlspecialchars($baris['nama_layanan']) ?></td>
                    <td><?= $baris['durasi_menit'] ?></td>
                    <td>
                        <div class="flex gap-2">
                            <a href="layanan.php?aksi=ubah&id=<?= $baris['id_layanan'] ?>" class="tombol bg-warn">Ubah</a>
                            <form method="POST" action="layanan.php?aksi=hapus&id=<?= $baris['id_layanan'] ?>" onsubmit="return confirm('Hapus layanan ini?')">
                                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                                <button type="submit" class="tombol bg-bad">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$daftar) { ?><tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>

<?php } else { ?>
    <div class="kartu max-w-2xl">
        <h1 class="judul mb-4"><?= $aksi === 'tambah' ? 'Tambah' : 'Ubah' ?> Layanan</h1>
        <?php if ($error) { ?>
            <div class="alert alert-error"><ul class="list-disc ml-5"><?php foreach ($error as $pesan_error) { ?><li><?= htmlspecialchars($pesan_error) ?></li><?php } ?></ul></div>
        <?php } ?>
        <form method="POST" action="layanan.php?aksi=<?= $aksi ?><?= $aksi === 'ubah' ? '&id=' . $id : '' ?>" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <div>
                <label class="label" for="nama_layanan">Nama Layanan</label>
                <input class="input" id="nama_layanan" name="nama_layanan" maxlength="50" value="<?= htmlspecialchars($form['nama_layanan']) ?>" required>
            </div>
            <div>
                <label class="label" for="durasi_menit">Durasi (menit)</label>
                <input class="input" id="durasi_menit" name="durasi_menit" type="number" min="5" max="480" value="<?= htmlspecialchars($form['durasi_menit']) ?>" required>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="tombol">Simpan</button>
                <a href="layanan.php" class="tombol bg-neutral">Batal</a>
            </div>
        </form>
    </div>
<?php } ?>
<?php include '../layout/bawah.php'; ?>
