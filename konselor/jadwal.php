<?php
// konselor/jadwal.php : CRUD jadwal praktik milik konselor yang login.
//   (kosong) daftar | tambah | ubah&id=.. | hapus&id=.. (POST)
// Jadwal dianggap "tersedia" bila belum ada janji yang memesannya, dan "dipesan" bila sudah ada.
// Jadwal yang sudah dipesan tidak boleh diubah/dihapus.
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'konselor') { header('Location: ../login.php?sebagai=konselor'); exit; }
$id_konselor = $_SESSION['id_profil'];

$aksi = $_GET['aksi'] ?? 'daftar';
if (!in_array($aksi, ['daftar', 'tambah', 'ubah', 'hapus'], true)) $aksi = 'daftar';
$id    = (int) ($_GET['id'] ?? 0);
$error = [];
$form  = ['tanggal' => date('Y-m-d'), 'jam_mulai' => '', 'jam_selesai' => ''];

// ===== 1. CEK JADWAL (untuk ubah & hapus) =====
// hanya jadwal milik konselor ini, dan belum dipesan
if ($aksi === 'ubah' || $aksi === 'hapus') {
    $hasil = mysqli_execute_query($koneksi,
        "SELECT tanggal, jam_mulai, jam_selesai,
                (SELECT COUNT(*) FROM Janji_Konseling j WHERE j.id_jadwal = jd.id_jadwal) AS jumlah_janji
         FROM Jadwal_Konselor jd
         WHERE jd.id_jadwal = ? AND jd.id_konselor = ?",
        [$id, $id_konselor]);
    $jadwal = mysqli_fetch_assoc($hasil);

    if (!$jadwal) {
        $_SESSION['pesan'] = ['Jadwal tidak ditemukan.', 'error'];
        header('Location: jadwal.php');
        exit;
    }
    if ($jadwal['jumlah_janji'] > 0) {
        $_SESSION['pesan'] = ['Jadwal yang sudah dipesan tidak dapat diubah atau dihapus.', 'error'];
        header('Location: jadwal.php');
        exit;
    }
    $form = ['tanggal' => $jadwal['tanggal'], 'jam_mulai' => substr($jadwal['jam_mulai'], 0, 5), 'jam_selesai' => substr($jadwal['jam_selesai'], 0, 5)];
}

// ===== 2. HAPUS =====
if ($aksi === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_execute_query($koneksi, "DELETE FROM Jadwal_Konselor WHERE id_jadwal = ? AND id_konselor = ?", [$id, $id_konselor]);
    $_SESSION['pesan'] = ['Jadwal berhasil dihapus.', 'ok'];
    header('Location: jadwal.php');
    exit;
}

// ===== 3. TAMBAH / UBAH =====
if (($aksi === 'tambah' || $aksi === 'ubah') && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['tanggal']     = trim($_POST['tanggal'] ?? '');
    $form['jam_mulai']   = trim($_POST['jam_mulai'] ?? '');
    $form['jam_selesai'] = trim($_POST['jam_selesai'] ?? '');

    $waktu = strtotime($form['tanggal']);
    if (!$waktu || date('Y-m-d', $waktu) !== $form['tanggal']) $error[] = 'Tanggal tidak valid.';
    elseif ($aksi === 'tambah' && $form['tanggal'] < date('Y-m-d')) $error[] = 'Tanggal tidak boleh sebelum hari ini.';
    if (!preg_match('/^\d{2}:\d{2}$/', $form['jam_mulai'])) $error[] = 'Jam mulai tidak valid.';
    if (!preg_match('/^\d{2}:\d{2}$/', $form['jam_selesai'])) $error[] = 'Jam selesai tidak valid.';
    if (!$error && $form['jam_selesai'] <= $form['jam_mulai']) $error[] = 'Jam selesai harus lebih besar dari jam mulai.';

    if (!$error) {
        if ($aksi === 'tambah') {
            mysqli_execute_query($koneksi,
                "INSERT INTO Jadwal_Konselor (tanggal, jam_mulai, jam_selesai, id_konselor) VALUES (?, ?, ?, ?)",
                [$form['tanggal'], $form['jam_mulai'], $form['jam_selesai'], $id_konselor]);
        } else {
            mysqli_execute_query($koneksi,
                "UPDATE Jadwal_Konselor SET tanggal = ?, jam_mulai = ?, jam_selesai = ? WHERE id_jadwal = ? AND id_konselor = ?",
                [$form['tanggal'], $form['jam_mulai'], $form['jam_selesai'], $id, $id_konselor]);
        }
        $_SESSION['pesan'] = ['Jadwal berhasil disimpan.', 'ok'];
        header('Location: jadwal.php');
        exit;
    }
}

// ===== 4. DAFTAR =====
if ($aksi === 'daftar') {
    $hasil = mysqli_execute_query($koneksi,
        "SELECT jd.id_jadwal, jd.tanggal, jd.jam_mulai, jd.jam_selesai,
                (SELECT COUNT(*) FROM Janji_Konseling j WHERE j.id_jadwal = jd.id_jadwal) AS jumlah_janji
         FROM Jadwal_Konselor jd
         WHERE jd.id_konselor = ?
         ORDER BY jd.tanggal DESC, jd.jam_mulai",
        [$id_konselor]);
    $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// ===== TAMPILAN =====
$judul = 'Jadwal Praktik';
include '../layout/atas.php';
?>

<?php if ($aksi === 'daftar') { ?>
    <div class="flex items-center justify-between mb-6">
        <h1 class="judul">Jadwal Praktik</h1>
        <a href="jadwal.php?aksi=tambah" class="tombol">Tambah Jadwal</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>Tanggal</th><th>Mulai</th><th>Selesai</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $baris) { ?>
                <tr>
                    <td><?= $baris['tanggal'] ?></td>
                    <td><?= substr($baris['jam_mulai'], 0, 5) ?></td>
                    <td><?= substr($baris['jam_selesai'], 0, 5) ?></td>
                    <td>
                        <?php if ($baris['jumlah_janji'] > 0) { ?>
                            <span class="badge badge-dijadwalkan">dipesan</span>
                        <?php } else { ?>
                            <span class="badge badge-selesai">tersedia</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($baris['jumlah_janji'] == 0) { ?>
                            <div class="flex gap-2">
                                <a href="jadwal.php?aksi=ubah&id=<?= $baris['id_jadwal'] ?>" class="tombol bg-warn">Ubah</a>
                                <form method="POST" action="jadwal.php?aksi=hapus&id=<?= $baris['id_jadwal'] ?>" onsubmit="return confirm('Hapus jadwal ini?')">
                                    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                                    <button type="submit" class="tombol bg-bad">Hapus</button>
                                </form>
                            </div>
                        <?php } else { ?>
                            <span class="text-muted text-xs">Kelola lewat menu Janji Masuk</span>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            <?php if (!$daftar) { ?><tr><td colspan="5" class="text-center text-muted">Belum ada jadwal.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>

<?php } else { ?>
    <div class="kartu max-w-2xl">
        <h1 class="judul mb-4"><?= $aksi === 'tambah' ? 'Tambah' : 'Ubah' ?> Jadwal Praktik</h1>
        <?php if ($error) { ?>
            <div class="alert alert-error"><ul class="list-disc ml-5"><?php foreach ($error as $pesan_error) { ?><li><?= htmlspecialchars($pesan_error) ?></li><?php } ?></ul></div>
        <?php } ?>
        <form method="POST" action="jadwal.php?aksi=<?= $aksi ?><?= $aksi === 'ubah' ? '&id=' . $id : '' ?>" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <div>
                <label class="label" for="tanggal">Tanggal</label>
                <input class="input" id="tanggal" name="tanggal" type="date" value="<?= htmlspecialchars($form['tanggal']) ?>" required>
            </div>
            <div>
                <label class="label" for="jam_mulai">Jam Mulai</label>
                <input class="input" id="jam_mulai" name="jam_mulai" type="time" value="<?= htmlspecialchars($form['jam_mulai']) ?>" required>
            </div>
            <div>
                <label class="label" for="jam_selesai">Jam Selesai</label>
                <input class="input" id="jam_selesai" name="jam_selesai" type="time" value="<?= htmlspecialchars($form['jam_selesai']) ?>" required>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="tombol">Simpan</button>
                <a href="jadwal.php" class="tombol bg-neutral">Batal</a>
            </div>
        </form>
    </div>
<?php } ?>
<?php include '../layout/bawah.php'; ?>
