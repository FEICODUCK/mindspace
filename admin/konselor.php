<?php
// admin/konselor.php : CRUD konselor. Satu file untuk semua aksi, dipilih lewat ?aksi=
//   (kosong) daftar | tambah | ubah&id=.. | hapus&id=.. (POST)
// Data konselor tersimpan di dua tabel: Pengguna (password) dan Konselor (izin praktik, dst).
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'admin') { header('Location: ../login.php?sebagai=admin'); exit; }

$aksi = $_GET['aksi'] ?? 'daftar';
if (!in_array($aksi, ['daftar', 'tambah', 'ubah', 'hapus'], true)) $aksi = 'daftar';
$id    = (int) ($_GET['id'] ?? 0);
$error = [];
$form  = ['nomor_izin_praktik' => '', 'spesialisasi' => '', 'pendidikan_terakhir' => ''];

// ===== 1. HAPUS =====
if ($aksi === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_begin_transaction($koneksi);
    try {
        $hasil    = mysqli_execute_query($koneksi, "SELECT id_akun FROM Konselor WHERE id_konselor = ?", [$id]);
        $konselor = mysqli_fetch_assoc($hasil);
        if ($konselor) {
            mysqli_execute_query($koneksi, "DELETE FROM Konselor WHERE id_konselor = ?", [$id]);
            mysqli_execute_query($koneksi, "DELETE FROM Pengguna WHERE id_akun = ?", [$konselor['id_akun']]);
        }
        mysqli_commit($koneksi);
        $_SESSION['pesan'] = ['Konselor berhasil dihapus.', 'ok'];
    } catch (mysqli_sql_exception $e) {
        $kode_error = mysqli_errno($koneksi);   // kode error MySQL (dibaca sebelum rollback)
        mysqli_rollback($koneksi);
        if ($kode_error != 1451) throw $e;      // 1451 = masih dipakai tabel lain (foreign key)
        $_SESSION['pesan'] = ['Konselor tidak dapat dihapus karena masih memiliki jadwal praktik.', 'error'];
    }
    header('Location: konselor.php');
    exit;
}

// ===== 2. TAMBAH / UBAH =====
if ($aksi === 'ubah') {
    $hasil = mysqli_execute_query($koneksi,
        "SELECT nomor_izin_praktik, spesialisasi, pendidikan_terakhir FROM Konselor WHERE id_konselor = ?", [$id]);
    $form = mysqli_fetch_assoc($hasil);
    if (!$form) {
        $_SESSION['pesan'] = ['Konselor tidak ditemukan.', 'error'];
        header('Location: konselor.php');
        exit;
    }
}

if (($aksi === 'tambah' || $aksi === 'ubah') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['nomor_izin_praktik']  = trim($_POST['nomor_izin_praktik'] ?? '');
    $form['spesialisasi']        = trim($_POST['spesialisasi'] ?? '');
    $form['pendidikan_terakhir'] = trim($_POST['pendidikan_terakhir'] ?? '');
    $password                    = $_POST['password'] ?? '';

    if ($form['nomor_izin_praktik'] === '' || mb_strlen($form['nomor_izin_praktik']) > 25) $error[] = 'Nomor izin praktik wajib diisi (maksimal 25 karakter).';
    if ($form['spesialisasi'] === '' || mb_strlen($form['spesialisasi']) > 50) $error[] = 'Spesialisasi wajib diisi (maksimal 50 karakter).';
    if ($form['pendidikan_terakhir'] === '' || mb_strlen($form['pendidikan_terakhir']) > 50) $error[] = 'Pendidikan terakhir wajib diisi (maksimal 50 karakter).';
    if (($aksi === 'tambah' || $password !== '') && strlen($password) < 6) $error[] = 'Password minimal 6 karakter.';

    // nomor izin dipakai untuk login, jadi tidak boleh kembar (kolomnya tidak ber-UNIQUE, jadi dicek di sini)
    if (!$error) {
        $hasil = mysqli_execute_query($koneksi,
            "SELECT COUNT(*) AS jumlah FROM Konselor WHERE nomor_izin_praktik = ? AND id_konselor <> ?",
            [$form['nomor_izin_praktik'], $id]);
        if (mysqli_fetch_assoc($hasil)['jumlah'] > 0) $error[] = 'Nomor izin praktik ini sudah dipakai konselor lain.';
    }

    if (!$error) {
        mysqli_begin_transaction($koneksi);
        if ($aksi === 'tambah') {
            mysqli_execute_query($koneksi,
                "INSERT INTO Pengguna (password_hash, tanggal_daftar) VALUES (?, CURDATE())",
                [password_hash($password, PASSWORD_DEFAULT)]);
            $id_akun = mysqli_insert_id($koneksi);
            mysqli_execute_query($koneksi,
                "INSERT INTO Konselor (nomor_izin_praktik, spesialisasi, pendidikan_terakhir, id_akun) VALUES (?, ?, ?, ?)",
                [$form['nomor_izin_praktik'], $form['spesialisasi'], $form['pendidikan_terakhir'], $id_akun]);
        } else {
            mysqli_execute_query($koneksi,
                "UPDATE Konselor SET nomor_izin_praktik = ?, spesialisasi = ?, pendidikan_terakhir = ? WHERE id_konselor = ?",
                [$form['nomor_izin_praktik'], $form['spesialisasi'], $form['pendidikan_terakhir'], $id]);
            if ($password !== '') {
                mysqli_execute_query($koneksi,
                    "UPDATE Pengguna p
                     JOIN Konselor k ON k.id_akun = p.id_akun
                     SET p.password_hash = ?
                     WHERE k.id_konselor = ?",
                    [password_hash($password, PASSWORD_DEFAULT), $id]);
            }
        }
        mysqli_commit($koneksi);
        $_SESSION['pesan'] = ['Konselor berhasil disimpan.', 'ok'];
        header('Location: konselor.php');
        exit;
    }
}

// ===== 3. DAFTAR =====
if ($aksi === 'daftar') {
    $hasil = mysqli_query($koneksi,
        "SELECT k.id_konselor, k.nomor_izin_praktik, k.spesialisasi, k.pendidikan_terakhir, p.tanggal_daftar
         FROM Konselor k
         JOIN Pengguna p ON p.id_akun = k.id_akun
         ORDER BY k.nomor_izin_praktik");
    $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// ===== TAMPILAN =====
$judul = 'Konselor';
include '../layout/atas.php';
?>

<?php if ($aksi === 'daftar') { ?>
    <div class="flex items-center justify-between mb-6">
        <h1 class="judul">Konselor</h1>
        <a href="konselor.php?aksi=tambah" class="tombol">Tambah Konselor</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>No. Izin Praktik</th><th>Spesialisasi</th><th>Pendidikan Terakhir</th><th>Tanggal Daftar</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $baris) { ?>
                <tr>
                    <td><?= htmlspecialchars($baris['nomor_izin_praktik']) ?></td>
                    <td><?= htmlspecialchars($baris['spesialisasi']) ?></td>
                    <td><?= htmlspecialchars($baris['pendidikan_terakhir']) ?></td>
                    <td><?= $baris['tanggal_daftar'] ?></td>
                    <td>
                        <div class="flex gap-2">
                            <a href="konselor.php?aksi=ubah&id=<?= $baris['id_konselor'] ?>" class="tombol bg-warn">Ubah</a>
                            <form method="POST" action="konselor.php?aksi=hapus&id=<?= $baris['id_konselor'] ?>" onsubmit="return confirm('Hapus konselor ini?')">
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
        <h1 class="judul mb-4"><?= $aksi === 'tambah' ? 'Tambah' : 'Ubah' ?> Konselor</h1>
        <?php if ($error) { ?>
            <div class="alert alert-error"><ul class="list-disc ml-5"><?php foreach ($error as $pesan_error) { ?><li><?= htmlspecialchars($pesan_error) ?></li><?php } ?></ul></div>
        <?php } ?>
        <form method="POST" action="konselor.php?aksi=<?= $aksi ?><?= $aksi === 'ubah' ? '&id=' . $id : '' ?>" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <div>
                <label class="label" for="nomor_izin_praktik">Nomor Izin Praktik</label>
                <input class="input" id="nomor_izin_praktik" name="nomor_izin_praktik" maxlength="25" value="<?= htmlspecialchars($form['nomor_izin_praktik']) ?>" required>
                <p class="bantuan">Dipakai konselor sebagai nama login.</p>
            </div>
            <div>
                <label class="label" for="spesialisasi">Spesialisasi</label>
                <input class="input" id="spesialisasi" name="spesialisasi" maxlength="50" value="<?= htmlspecialchars($form['spesialisasi']) ?>" required>
            </div>
            <div>
                <label class="label" for="pendidikan_terakhir">Pendidikan Terakhir</label>
                <input class="input" id="pendidikan_terakhir" name="pendidikan_terakhir" maxlength="50" value="<?= htmlspecialchars($form['pendidikan_terakhir']) ?>" required>
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input class="input" id="password" name="password" type="password" <?= $aksi === 'tambah' ? 'required' : '' ?>>
                <p class="bantuan">Minimal 6 karakter.<?= $aksi === 'ubah' ? ' Kosongkan bila tidak ingin mengganti.' : '' ?></p>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="tombol">Simpan</button>
                <a href="konselor.php" class="tombol bg-neutral">Batal</a>
            </div>
        </form>
    </div>
<?php } ?>
<?php include '../layout/bawah.php'; ?>
