<?php
// konselor/catatan.php : catatan konseling. Satu sesi memiliki satu catatan.
//   (kosong) daftar | tambah&id_sesi=.. | ubah&id=.. | hapus&id=.. (POST)
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'konselor') { header('Location: ../login.php?sebagai=konselor'); exit; }
$id_konselor = $_SESSION['id_profil'];

$aksi = $_GET['aksi'] ?? 'daftar';
if (!in_array($aksi, ['daftar', 'tambah', 'ubah', 'hapus'], true)) $aksi = 'daftar';
$id      = (int) ($_GET['id'] ?? 0);        // id_catatan (ubah / hapus)
$id_sesi = (int) ($_GET['id_sesi'] ?? 0);   // id_sesi (tambah)
$error = [];
$form  = ['isi_catatan' => '', 'rekomendasi' => '', 'tanggal_pembuatan' => date('Y-m-d')];
$info  = [];                                // keterangan sesi yang tampil di atas form

// ===== 1. CEK DATA =====
if ($aksi === 'tambah') {
    // sesi harus milik konselor ini dan belum punya catatan
    $hasil = mysqli_execute_query($koneksi,
        "SELECT s.id_sesi, jd.tanggal, m.nim,
                (SELECT COUNT(*) FROM Catatan_Konseling c WHERE c.id_sesi = s.id_sesi) AS jumlah_catatan
         FROM Sesi_Konseling s
         JOIN Janji_Konseling j  ON j.id_janji     = s.id_janji
         JOIN Jadwal_Konselor jd ON jd.id_jadwal   = j.id_jadwal
         JOIN Mahasiswa m        ON m.id_mahasiswa = j.id_mahasiswa
         WHERE s.id_sesi = ? AND jd.id_konselor = ?",
        [$id_sesi, $id_konselor]);
    $info = mysqli_fetch_assoc($hasil);

    if (!$info) {
        $_SESSION['pesan'] = ['Sesi tidak ditemukan.', 'error'];
        header('Location: sesi.php');
        exit;
    }
    if ($info['jumlah_catatan'] > 0) {
        $_SESSION['pesan'] = ['Sesi ini sudah memiliki catatan.', 'error'];
        header('Location: catatan.php');
        exit;
    }
}

if ($aksi === 'ubah' || $aksi === 'hapus') {
    // catatan harus berasal dari sesi milik konselor ini
    $hasil = mysqli_execute_query($koneksi,
        "SELECT c.isi_catatan, c.rekomendasi, c.tanggal_pembuatan, jd.tanggal, m.nim
         FROM Catatan_Konseling c
         JOIN Sesi_Konseling s   ON s.id_sesi      = c.id_sesi
         JOIN Janji_Konseling j  ON j.id_janji     = s.id_janji
         JOIN Jadwal_Konselor jd ON jd.id_jadwal   = j.id_jadwal
         JOIN Mahasiswa m        ON m.id_mahasiswa = j.id_mahasiswa
         WHERE c.id_catatan = ? AND jd.id_konselor = ?",
        [$id, $id_konselor]);
    $info = mysqli_fetch_assoc($hasil);

    if (!$info) {
        $_SESSION['pesan'] = ['Catatan tidak ditemukan.', 'error'];
        header('Location: catatan.php');
        exit;
    }
    $form = ['isi_catatan' => $info['isi_catatan'], 'rekomendasi' => $info['rekomendasi'], 'tanggal_pembuatan' => $info['tanggal_pembuatan']];
}

// ===== 2. HAPUS =====
if ($aksi === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_execute_query($koneksi, "DELETE FROM Catatan_Konseling WHERE id_catatan = ?", [$id]);
    $_SESSION['pesan'] = ['Catatan berhasil dihapus.', 'ok'];
    header('Location: catatan.php');
    exit;
}

// ===== 3. TAMBAH / UBAH =====
if (($aksi === 'tambah' || $aksi === 'ubah') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['isi_catatan']       = trim($_POST['isi_catatan'] ?? '');
    $form['rekomendasi']       = trim($_POST['rekomendasi'] ?? '');
    $form['tanggal_pembuatan'] = trim($_POST['tanggal_pembuatan'] ?? '');

    if ($form['isi_catatan'] === '' || mb_strlen($form['isi_catatan']) > 255) $error[] = 'Isi catatan wajib diisi (maksimal 255 karakter).';
    if ($form['rekomendasi'] === '' || mb_strlen($form['rekomendasi']) > 255) $error[] = 'Rekomendasi wajib diisi (maksimal 255 karakter).';
    $waktu = strtotime($form['tanggal_pembuatan']);
    if (!$waktu || date('Y-m-d', $waktu) !== $form['tanggal_pembuatan']) $error[] = 'Tanggal pembuatan tidak valid.';

    if (!$error) {
        if ($aksi === 'tambah') {
            mysqli_execute_query($koneksi,
                "INSERT INTO Catatan_Konseling (isi_catatan, rekomendasi, tanggal_pembuatan, id_sesi) VALUES (?, ?, ?, ?)",
                [$form['isi_catatan'], $form['rekomendasi'], $form['tanggal_pembuatan'], $id_sesi]);
        } else {
            mysqli_execute_query($koneksi,
                "UPDATE Catatan_Konseling SET isi_catatan = ?, rekomendasi = ?, tanggal_pembuatan = ? WHERE id_catatan = ?",
                [$form['isi_catatan'], $form['rekomendasi'], $form['tanggal_pembuatan'], $id]);
        }
        $_SESSION['pesan'] = ['Catatan berhasil disimpan.', 'ok'];
        header('Location: catatan.php');
        exit;
    }
}

// ===== 4. DAFTAR =====
if ($aksi === 'daftar') {
    $hasil = mysqli_execute_query($koneksi,
        "SELECT c.id_catatan, jd.tanggal, m.nim, c.isi_catatan, c.rekomendasi, c.tanggal_pembuatan
         FROM Catatan_Konseling c
         JOIN Sesi_Konseling s   ON s.id_sesi      = c.id_sesi
         JOIN Janji_Konseling j  ON j.id_janji     = s.id_janji
         JOIN Jadwal_Konselor jd ON jd.id_jadwal   = j.id_jadwal
         JOIN Mahasiswa m        ON m.id_mahasiswa = j.id_mahasiswa
         WHERE jd.id_konselor = ?
         ORDER BY c.tanggal_pembuatan DESC, c.id_catatan DESC",
        [$id_konselor]);
    $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// ===== TAMPILAN =====
$judul = 'Catatan Konseling';
include '../layout/atas.php';
?>

<?php if ($aksi === 'daftar') { ?>
    <div class="flex items-center justify-between mb-6">
        <h1 class="judul">Catatan Konseling</h1>
        <a href="sesi.php" class="tombol">Tulis dari Sesi</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>Tanggal Sesi</th><th>Mahasiswa</th><th>Catatan</th><th>Rekomendasi</th><th>Dibuat</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $baris) { ?>
                <tr>
                    <td><?= $baris['tanggal'] ?></td>
                    <td>NIM <?= htmlspecialchars($baris['nim']) ?></td>
                    <td><?= htmlspecialchars(mb_strimwidth($baris['isi_catatan'], 0, 80, '...')) ?></td>
                    <td><?= htmlspecialchars(mb_strimwidth($baris['rekomendasi'], 0, 80, '...')) ?></td>
                    <td><?= $baris['tanggal_pembuatan'] ?></td>
                    <td>
                        <div class="flex gap-2">
                            <a href="catatan.php?aksi=ubah&id=<?= $baris['id_catatan'] ?>" class="tombol bg-warn">Ubah</a>
                            <form method="POST" action="catatan.php?aksi=hapus&id=<?= $baris['id_catatan'] ?>" onsubmit="return confirm('Hapus catatan ini?')">
                                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                                <button type="submit" class="tombol bg-bad">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$daftar) { ?><tr><td colspan="6" class="text-center text-muted">Belum ada catatan. Tulis dari menu Sesi Konseling.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>

<?php } else { ?>
    <div class="kartu max-w-2xl">
        <h1 class="judul mb-1"><?= $aksi === 'tambah' ? 'Tulis' : 'Ubah' ?> Catatan Konseling</h1>
        <p class="text-muted mb-4">Mahasiswa NIM <?= htmlspecialchars($info['nim']) ?> &bull; Sesi <?= $info['tanggal'] ?></p>
        <?php if ($error) { ?>
            <div class="alert alert-error"><ul class="list-disc ml-5"><?php foreach ($error as $pesan_error) { ?><li><?= htmlspecialchars($pesan_error) ?></li><?php } ?></ul></div>
        <?php } ?>
        <form method="POST" action="catatan.php?aksi=<?= $aksi ?><?= $aksi === 'tambah' ? '&id_sesi=' . $id_sesi : '&id=' . $id ?>" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <div>
                <label class="label" for="isi_catatan">Isi Catatan</label>
                <textarea class="input" id="isi_catatan" name="isi_catatan" rows="4" maxlength="255" required><?= htmlspecialchars($form['isi_catatan']) ?></textarea>
                <p class="bantuan">Maksimal 255 karakter.</p>
            </div>
            <div>
                <label class="label" for="rekomendasi">Rekomendasi</label>
                <textarea class="input" id="rekomendasi" name="rekomendasi" rows="3" maxlength="255" required><?= htmlspecialchars($form['rekomendasi']) ?></textarea>
            </div>
            <div>
                <label class="label" for="tanggal_pembuatan">Tanggal Pembuatan</label>
                <input class="input" id="tanggal_pembuatan" name="tanggal_pembuatan" type="date" value="<?= htmlspecialchars($form['tanggal_pembuatan']) ?>" required>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="tombol">Simpan</button>
                <a href="catatan.php" class="tombol bg-neutral">Batal</a>
            </div>
        </form>
    </div>
<?php } ?>
<?php include '../layout/bawah.php'; ?>
