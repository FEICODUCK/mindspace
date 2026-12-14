<?php
// admin/mahasiswa.php : CRUD mahasiswa. Satu file untuk semua aksi, dipilih lewat ?aksi=
//   (kosong) daftar | tambah | ubah&id=.. | hapus&id=.. (POST)
// Data mahasiswa tersimpan di dua tabel: Pengguna (password) dan Mahasiswa (NIM, fakultas, angkatan).
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'admin') { header('Location: ../login.php?sebagai=admin'); exit; }

$aksi = $_GET['aksi'] ?? 'daftar';
if (!in_array($aksi, ['daftar', 'tambah', 'ubah', 'hapus'], true)) $aksi = 'daftar';
$id    = (int) ($_GET['id'] ?? 0);
$error = [];
$form  = ['nim' => '', 'fakultas' => '', 'angkatan' => date('Y')];

// ===== 1. HAPUS =====
if ($aksi === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_begin_transaction($koneksi);
    try {
        $hasil = mysqli_execute_query($koneksi, "SELECT id_akun FROM Mahasiswa WHERE id_mahasiswa = ?", [$id]);
        $mhs   = mysqli_fetch_assoc($hasil);
        if ($mhs) {
            mysqli_execute_query($koneksi, "DELETE FROM Mahasiswa WHERE id_mahasiswa = ?", [$id]);
            mysqli_execute_query($koneksi, "DELETE FROM Pengguna WHERE id_akun = ?", [$mhs['id_akun']]);
        }
        mysqli_commit($koneksi);
        $_SESSION['pesan'] = ['Mahasiswa berhasil dihapus.', 'ok'];
    } catch (mysqli_sql_exception $e) {
        $kode_error = mysqli_errno($koneksi);   // kode error MySQL (dibaca sebelum rollback)
        mysqli_rollback($koneksi);
        if ($kode_error != 1451) throw $e;      // 1451 = masih dipakai tabel lain (foreign key)
        $_SESSION['pesan'] = ['Mahasiswa tidak dapat dihapus karena sudah memiliki janji atau hasil asesmen.', 'error'];
    }
    header('Location: mahasiswa.php');
    exit;
}

// ===== 2. TAMBAH / UBAH =====
if ($aksi === 'ubah') {
    // isi form dengan data lama
    $hasil = mysqli_execute_query($koneksi, "SELECT nim, fakultas, angkatan FROM Mahasiswa WHERE id_mahasiswa = ?", [$id]);
    $form  = mysqli_fetch_assoc($hasil);
    if (!$form) {
        $_SESSION['pesan'] = ['Mahasiswa tidak ditemukan.', 'error'];
        header('Location: mahasiswa.php');
        exit;
    }
}

if (($aksi === 'tambah' || $aksi === 'ubah') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['nim']      = trim($_POST['nim'] ?? '');
    $form['fakultas'] = trim($_POST['fakultas'] ?? '');
    $form['angkatan'] = trim($_POST['angkatan'] ?? '');
    $password         = $_POST['password'] ?? '';

    if ($form['nim'] === '' || mb_strlen($form['nim']) > 20) $error[] = 'NIM wajib diisi (maksimal 20 karakter).';
    if ($form['fakultas'] === '' || mb_strlen($form['fakultas']) > 255) $error[] = 'Fakultas wajib diisi (maksimal 255 karakter).';
    if (!ctype_digit($form['angkatan']) || $form['angkatan'] < 2000 || $form['angkatan'] > date('Y') + 1) $error[] = 'Angkatan tidak valid.';
    // password wajib saat tambah; saat ubah boleh kosong (= tidak diganti)
    if (($aksi === 'tambah' || $password !== '') && strlen($password) < 6) $error[] = 'Password minimal 6 karakter.';

    if (!$error) {
        mysqli_begin_transaction($koneksi);
        try {
            if ($aksi === 'tambah') {
                mysqli_execute_query($koneksi,
                    "INSERT INTO Pengguna (password_hash, tanggal_daftar) VALUES (?, CURDATE())",
                    [password_hash($password, PASSWORD_DEFAULT)]);
                $id_akun = mysqli_insert_id($koneksi);
                mysqli_execute_query($koneksi,
                    "INSERT INTO Mahasiswa (nim, fakultas, angkatan, id_akun) VALUES (?, ?, ?, ?)",
                    [$form['nim'], $form['fakultas'], $form['angkatan'], $id_akun]);
            } else {
                mysqli_execute_query($koneksi,
                    "UPDATE Mahasiswa SET nim = ?, fakultas = ?, angkatan = ? WHERE id_mahasiswa = ?",
                    [$form['nim'], $form['fakultas'], $form['angkatan'], $id]);
                if ($password !== '') {
                    mysqli_execute_query($koneksi,
                        "UPDATE Pengguna p
                         JOIN Mahasiswa m ON m.id_akun = p.id_akun
                         SET p.password_hash = ?
                         WHERE m.id_mahasiswa = ?",
                        [password_hash($password, PASSWORD_DEFAULT), $id]);
                }
            }
            mysqli_commit($koneksi);
            $_SESSION['pesan'] = ['Mahasiswa berhasil disimpan.', 'ok'];
            header('Location: mahasiswa.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $kode_error = mysqli_errno($koneksi);   // kode error MySQL (dibaca sebelum rollback)
            mysqli_rollback($koneksi);
            if ($kode_error != 1062) throw $e;
            $error[] = 'NIM ini sudah dipakai mahasiswa lain.';
        }
    }
}

// ===== 3. DAFTAR =====
if ($aksi === 'daftar') {
    $hasil = mysqli_query($koneksi,
        "SELECT m.id_mahasiswa, m.nim, m.fakultas, m.angkatan, p.tanggal_daftar
         FROM Mahasiswa m
         JOIN Pengguna p ON p.id_akun = m.id_akun
         ORDER BY m.nim");
    $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// ===== TAMPILAN =====
$judul = 'Mahasiswa';
include '../layout/atas.php';
?>

<?php if ($aksi === 'daftar') { ?>
    <div class="flex items-center justify-between mb-6">
        <h1 class="judul">Mahasiswa</h1>
        <a href="mahasiswa.php?aksi=tambah" class="tombol">Tambah Mahasiswa</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>NIM</th><th>Fakultas</th><th>Angkatan</th><th>Tanggal Daftar</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $baris) { ?>
                <tr>
                    <td><?= htmlspecialchars($baris['nim']) ?></td>
                    <td><?= htmlspecialchars($baris['fakultas']) ?></td>
                    <td><?= $baris['angkatan'] ?></td>
                    <td><?= $baris['tanggal_daftar'] ?></td>
                    <td>
                        <div class="flex gap-2">
                            <a href="mahasiswa.php?aksi=ubah&id=<?= $baris['id_mahasiswa'] ?>" class="tombol bg-warn">Ubah</a>
                            <form method="POST" action="mahasiswa.php?aksi=hapus&id=<?= $baris['id_mahasiswa'] ?>" onsubmit="return confirm('Hapus mahasiswa ini?')">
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
        <h1 class="judul mb-4"><?= $aksi === 'tambah' ? 'Tambah' : 'Ubah' ?> Mahasiswa</h1>
        <?php if ($error) { ?>
            <div class="alert alert-error"><ul class="list-disc ml-5"><?php foreach ($error as $e) { ?><li><?= htmlspecialchars($e) ?></li><?php } ?></ul></div>
        <?php } ?>
        <form method="POST" action="mahasiswa.php?aksi=<?= $aksi ?><?= $aksi === 'ubah' ? '&id=' . $id : '' ?>" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <div>
                <label class="label" for="nim">NIM</label>
                <input class="input" id="nim" name="nim" maxlength="20" value="<?= htmlspecialchars($form['nim']) ?>" required>
            </div>
            <div>
                <label class="label" for="fakultas">Fakultas</label>
                <input class="input" id="fakultas" name="fakultas" maxlength="255" value="<?= htmlspecialchars($form['fakultas']) ?>" required>
            </div>
            <div>
                <label class="label" for="angkatan">Angkatan</label>
                <input class="input" id="angkatan" name="angkatan" type="number" min="2000" max="<?= date('Y') + 1 ?>" value="<?= htmlspecialchars($form['angkatan']) ?>" required>
            </div>
            <div>
                <label class="label" for="password">Password</label>
                <input class="input" id="password" name="password" type="password" <?= $aksi === 'tambah' ? 'required' : '' ?>>
                <p class="bantuan">Minimal 6 karakter.<?= $aksi === 'ubah' ? ' Kosongkan bila tidak ingin mengganti.' : '' ?></p>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="tombol">Simpan</button>
                <a href="mahasiswa.php" class="tombol bg-neutral">Batal</a>
            </div>
        </form>
    </div>
<?php } ?>
<?php include '../layout/bawah.php'; ?>
