<?php
// konselor/sesi.php : sesi konseling dari janji milik konselor yang login.
//   (kosong) daftar | tambah&id_janji=.. | ubah&id=.. | hapus&id=.. (POST)
// Satu janji hanya boleh punya satu sesi. Sesi yang sudah punya catatan tidak dapat dihapus.
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'konselor') { header('Location: ../login.php?sebagai=konselor'); exit; }
$id_konselor = $_SESSION['id_profil'];

$aksi = $_GET['aksi'] ?? 'daftar';
if (!in_array($aksi, ['daftar', 'tambah', 'ubah', 'hapus'], true)) $aksi = 'daftar';
$id       = (int) ($_GET['id'] ?? 0);          // id_sesi (ubah / hapus)
$id_janji = (int) ($_GET['id_janji'] ?? 0);    // id_janji (tambah)
$error  = [];
$form   = ['waktu_mulai' => '', 'waktu_selesai' => '', 'metode_konseling' => 'Daring'];
$info   = [];                                  // keterangan janji/sesi yang tampil di atas form
$metode_pilihan = ['Daring', 'Luring'];

// ===== 1. CEK DATA =====
if ($aksi === 'tambah') {
    // janji harus milik konselor ini dan belum punya sesi
    $hasil = mysqli_execute_query($koneksi,
        "SELECT j.id_janji, jd.tanggal, jd.jam_mulai, jd.jam_selesai, m.nim,
                (SELECT COUNT(*) FROM Sesi_Konseling s WHERE s.id_janji = j.id_janji) AS jumlah_sesi
         FROM Janji_Konseling j
         JOIN Jadwal_Konselor jd ON jd.id_jadwal   = j.id_jadwal
         JOIN Mahasiswa m        ON m.id_mahasiswa = j.id_mahasiswa
         WHERE j.id_janji = ? AND jd.id_konselor = ?",
        [$id_janji, $id_konselor]);
    $info = mysqli_fetch_assoc($hasil);

    if (!$info) {
        $_SESSION['pesan'] = ['Janji tidak ditemukan.', 'error'];
        header('Location: janji.php');
        exit;
    }
    if ($info['jumlah_sesi'] > 0) {
        $_SESSION['pesan'] = ['Janji ini sudah memiliki sesi.', 'error'];
        header('Location: sesi.php');
        exit;
    }
    // waktu sesi diisi awal dari jadwal
    $form['waktu_mulai']   = substr($info['jam_mulai'], 0, 5);
    $form['waktu_selesai'] = substr($info['jam_selesai'], 0, 5);
}

if ($aksi === 'ubah' || $aksi === 'hapus') {
    // sesi harus milik konselor ini
    $hasil = mysqli_execute_query($koneksi,
        "SELECT s.waktu_mulai, s.waktu_selesai, s.metode_konseling, jd.tanggal, m.nim,
                (SELECT COUNT(*) FROM Catatan_Konseling c WHERE c.id_sesi = s.id_sesi) AS jumlah_catatan
         FROM Sesi_Konseling s
         JOIN Janji_Konseling j  ON j.id_janji     = s.id_janji
         JOIN Jadwal_Konselor jd ON jd.id_jadwal   = j.id_jadwal
         JOIN Mahasiswa m        ON m.id_mahasiswa = j.id_mahasiswa
         WHERE s.id_sesi = ? AND jd.id_konselor = ?",
        [$id, $id_konselor]);
    $info = mysqli_fetch_assoc($hasil);

    if (!$info) {
        $_SESSION['pesan'] = ['Sesi tidak ditemukan.', 'error'];
        header('Location: sesi.php');
        exit;
    }
    $form = [
        'waktu_mulai'      => substr($info['waktu_mulai'], 0, 5),
        'waktu_selesai'    => substr($info['waktu_selesai'], 0, 5),
        'metode_konseling' => $info['metode_konseling'],
    ];
}

// ===== 2. HAPUS =====
if ($aksi === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($info['jumlah_catatan'] > 0) {
        $_SESSION['pesan'] = ['Sesi tidak dapat dihapus karena sudah memiliki catatan.', 'error'];
    } else {
        mysqli_execute_query($koneksi, "DELETE FROM Sesi_Konseling WHERE id_sesi = ?", [$id]);
        $_SESSION['pesan'] = ['Sesi berhasil dihapus.', 'ok'];
    }
    header('Location: sesi.php');
    exit;
}

// ===== 3. TAMBAH / UBAH =====
if (($aksi === 'tambah' || $aksi === 'ubah') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['waktu_mulai']      = trim($_POST['waktu_mulai'] ?? '');
    $form['waktu_selesai']    = trim($_POST['waktu_selesai'] ?? '');
    $form['metode_konseling'] = trim($_POST['metode_konseling'] ?? '');

    if (!preg_match('/^\d{2}:\d{2}$/', $form['waktu_mulai'])) $error[] = 'Waktu mulai tidak valid.';
    if (!preg_match('/^\d{2}:\d{2}$/', $form['waktu_selesai'])) $error[] = 'Waktu selesai tidak valid.';
    if (!$error && $form['waktu_selesai'] <= $form['waktu_mulai']) $error[] = 'Waktu selesai harus lebih besar dari waktu mulai.';
    if (!in_array($form['metode_konseling'], $metode_pilihan, true)) $error[] = 'Metode konseling tidak valid.';

    if (!$error) {
        if ($aksi === 'tambah') {
            mysqli_execute_query($koneksi,
                "INSERT INTO Sesi_Konseling (waktu_mulai, waktu_selesai, metode_konseling, id_janji) VALUES (?, ?, ?, ?)",
                [$form['waktu_mulai'], $form['waktu_selesai'], $form['metode_konseling'], $id_janji]);
        } else {
            mysqli_execute_query($koneksi,
                "UPDATE Sesi_Konseling SET waktu_mulai = ?, waktu_selesai = ?, metode_konseling = ? WHERE id_sesi = ?",
                [$form['waktu_mulai'], $form['waktu_selesai'], $form['metode_konseling'], $id]);
        }
        $_SESSION['pesan'] = ['Sesi berhasil disimpan.', 'ok'];
        header('Location: sesi.php');
        exit;
    }
}

// ===== 4. DAFTAR =====
if ($aksi === 'daftar') {
    $hasil = mysqli_execute_query($koneksi,
        "SELECT s.id_sesi, jd.tanggal, m.nim, s.waktu_mulai, s.waktu_selesai, s.metode_konseling, c.id_catatan
         FROM Sesi_Konseling s
         JOIN Janji_Konseling j  ON j.id_janji     = s.id_janji
         JOIN Jadwal_Konselor jd ON jd.id_jadwal   = j.id_jadwal
         JOIN Mahasiswa m        ON m.id_mahasiswa = j.id_mahasiswa
         LEFT JOIN Catatan_Konseling c ON c.id_sesi = s.id_sesi
         WHERE jd.id_konselor = ?
         ORDER BY jd.tanggal DESC, s.waktu_mulai DESC",
        [$id_konselor]);
    $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// ===== TAMPILAN =====
$judul = 'Sesi Konseling';
include '../layout/atas.php';
?>

<?php if ($aksi === 'daftar') { ?>
    <div class="flex items-center justify-between mb-6">
        <h1 class="judul">Sesi Konseling</h1>
        <a href="janji.php" class="tombol">Buat Sesi dari Janji</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>Tanggal</th><th>Mahasiswa</th><th>Mulai</th><th>Selesai</th><th>Metode</th><th>Catatan</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $baris) { ?>
                <tr>
                    <td><?= $baris['tanggal'] ?></td>
                    <td>NIM <?= htmlspecialchars($baris['nim']) ?></td>
                    <td><?= substr($baris['waktu_mulai'], 0, 5) ?></td>
                    <td><?= substr($baris['waktu_selesai'], 0, 5) ?></td>
                    <td><?= htmlspecialchars($baris['metode_konseling']) ?></td>
                    <td>
                        <?php if ($baris['id_catatan']) { ?>
                            <a href="catatan.php?aksi=ubah&id=<?= $baris['id_catatan'] ?>" class="tombol bg-accent text-brand-dark">Lihat Catatan</a>
                        <?php } else { ?>
                            <a href="catatan.php?aksi=tambah&id_sesi=<?= $baris['id_sesi'] ?>" class="tombol bg-accent text-brand-dark">Tulis Catatan</a>
                        <?php } ?>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="sesi.php?aksi=ubah&id=<?= $baris['id_sesi'] ?>" class="tombol bg-warn">Ubah</a>
                            <?php if (!$baris['id_catatan']) { ?>
                                <form method="POST" action="sesi.php?aksi=hapus&id=<?= $baris['id_sesi'] ?>" onsubmit="return confirm('Hapus sesi ini?')">
                                    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                                    <button type="submit" class="tombol bg-bad">Hapus</button>
                                </form>
                            <?php } ?>
                        </div>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$daftar) { ?><tr><td colspan="7" class="text-center text-muted">Belum ada sesi. Buat dari menu Janji Masuk.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>

<?php } else { ?>
    <div class="kartu max-w-2xl">
        <h1 class="judul mb-1"><?= $aksi === 'tambah' ? 'Buat' : 'Ubah' ?> Sesi Konseling</h1>
        <p class="text-muted mb-4">Mahasiswa NIM <?= htmlspecialchars($info['nim']) ?> &bull; <?= $info['tanggal'] ?></p>
        <?php if ($error) { ?>
            <div class="alert alert-error"><ul class="list-disc ml-5"><?php foreach ($error as $pesan_error) { ?><li><?= htmlspecialchars($pesan_error) ?></li><?php } ?></ul></div>
        <?php } ?>
        <form method="POST" action="sesi.php?aksi=<?= $aksi ?><?= $aksi === 'tambah' ? '&id_janji=' . $id_janji : '&id=' . $id ?>" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <div>
                <label class="label" for="waktu_mulai">Waktu Mulai</label>
                <input class="input" id="waktu_mulai" name="waktu_mulai" type="time" value="<?= htmlspecialchars($form['waktu_mulai']) ?>" required>
            </div>
            <div>
                <label class="label" for="waktu_selesai">Waktu Selesai</label>
                <input class="input" id="waktu_selesai" name="waktu_selesai" type="time" value="<?= htmlspecialchars($form['waktu_selesai']) ?>" required>
            </div>
            <div>
                <label class="label" for="metode_konseling">Metode</label>
                <select class="input" id="metode_konseling" name="metode_konseling" required>
                    <?php foreach ($metode_pilihan as $pilihan) { ?>
                        <option value="<?= $pilihan ?>" <?= $form['metode_konseling'] === $pilihan ? 'selected' : '' ?>><?= $pilihan ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="tombol">Simpan</button>
                <a href="sesi.php" class="tombol bg-neutral">Batal</a>
            </div>
        </form>
    </div>
<?php } ?>
<?php include '../layout/bawah.php'; ?>
