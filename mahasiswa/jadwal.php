<?php
// mahasiswa/jadwal.php : jadwal konselor yang masih tersedia, dan form pemesanan janji.
//   (kosong) daftar jadwal tersedia | pesan&id_jadwal=.. (form + simpan)
// Jadwal "tersedia" = belum lewat dan belum dipesan siapa pun (tidak ada baris di Janji_Konseling).
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'mahasiswa') { header('Location: ../login.php'); exit; }
$id_mahasiswa = $_SESSION['id_profil'];

$aksi = $_GET['aksi'] ?? 'daftar';
if (!in_array($aksi, ['daftar', 'pesan'], true)) $aksi = 'daftar';
$id_jadwal = (int) ($_GET['id_jadwal'] ?? 0);
$error = [];
$form  = ['id_layanan' => '', 'keluhan_awal' => ''];

// ===== 1. FORM PESAN: cek jadwal masih tersedia =====
if ($aksi === 'pesan') {
    $hasil = mysqli_execute_query($koneksi,
        "SELECT jd.id_jadwal, jd.tanggal, jd.jam_mulai, jd.jam_selesai, k.spesialisasi, k.pendidikan_terakhir
         FROM Jadwal_Konselor jd
         JOIN Konselor k ON k.id_konselor = jd.id_konselor
         WHERE jd.id_jadwal = ?
           AND TIMESTAMP(jd.tanggal, jd.jam_mulai) >= NOW()
           AND NOT EXISTS (SELECT 1 FROM Janji_Konseling j WHERE j.id_jadwal = jd.id_jadwal)",
        [$id_jadwal]);
    $jadwal = mysqli_fetch_assoc($hasil);

    if (!$jadwal) {
        $_SESSION['pesan'] = ['Jadwal ini sudah tidak tersedia. Pilih jadwal lain.', 'error'];
        header('Location: jadwal.php');
        exit;
    }

    $hasil   = mysqli_query($koneksi, "SELECT id_layanan, nama_layanan, durasi_menit FROM Layanan ORDER BY nama_layanan");
    $layanan = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

    // ===== 2. SIMPAN JANJI =====
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $form['id_layanan']   = trim($_POST['id_layanan'] ?? '');
        $form['keluhan_awal'] = trim($_POST['keluhan_awal'] ?? '');

        if (!in_array($form['id_layanan'], array_column($layanan, 'id_layanan'))) $error[] = 'Layanan wajib dipilih.';
        if ($form['keluhan_awal'] === '' || mb_strlen($form['keluhan_awal']) > 255) $error[] = 'Keluhan awal wajib diisi (maksimal 255 karakter).';

        if (!$error) {
            // INSERT ... SELECT: janji hanya dibuat bila jadwal masih tersedia pada saat yang sama
            // (mencegah dua mahasiswa memesan jadwal yang sama)
            mysqli_execute_query($koneksi,
                "INSERT INTO Janji_Konseling (tanggal_pemesanan, keluhan_awal, id_mahasiswa, id_jadwal, id_layanan)
                 SELECT CURDATE(), ?, ?, jd.id_jadwal, ?
                 FROM Jadwal_Konselor jd
                 WHERE jd.id_jadwal = ?
                   AND TIMESTAMP(jd.tanggal, jd.jam_mulai) >= NOW()
                   AND NOT EXISTS (SELECT 1 FROM Janji_Konseling j WHERE j.id_jadwal = jd.id_jadwal)",
                [$form['keluhan_awal'], $id_mahasiswa, $form['id_layanan'], $id_jadwal]);

            if (mysqli_affected_rows($koneksi) === 1) {
                $_SESSION['pesan'] = ['Janji konseling berhasil dibuat.', 'ok'];
                header('Location: janji.php');
            } else {
                $_SESSION['pesan'] = ['Maaf, jadwal ini baru saja dipesan orang lain. Pilih jadwal lain.', 'error'];
                header('Location: jadwal.php');
            }
            exit;
        }
    }
}

// ===== 3. DAFTAR JADWAL TERSEDIA =====
if ($aksi === 'daftar') {
    $hasil = mysqli_query($koneksi,
        "SELECT jd.id_jadwal, jd.tanggal, jd.jam_mulai, jd.jam_selesai, k.spesialisasi, k.pendidikan_terakhir
         FROM Jadwal_Konselor jd
         JOIN Konselor k ON k.id_konselor = jd.id_konselor
         WHERE TIMESTAMP(jd.tanggal, jd.jam_mulai) >= NOW()
           AND NOT EXISTS (SELECT 1 FROM Janji_Konseling j WHERE j.id_jadwal = jd.id_jadwal)
         ORDER BY jd.tanggal, jd.jam_mulai");
    $daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

// ===== TAMPILAN =====
$judul = 'Jadwal Konselor';
$menu_aktif = 'jadwal.php';
include '../layout/atas.php';
?>

<?php if ($aksi === 'daftar') { ?>
    <h1 class="judul mb-6">Jadwal Konselor Tersedia</h1>
    <div class="overflow-x-auto">
        <table class="tabel">
            <thead><tr><th>Tanggal</th><th>Mulai</th><th>Selesai</th><th>Spesialisasi</th><th>Pendidikan</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($daftar as $baris) { ?>
                <tr>
                    <td><?= $baris['tanggal'] ?></td>
                    <td><?= substr($baris['jam_mulai'], 0, 5) ?></td>
                    <td><?= substr($baris['jam_selesai'], 0, 5) ?></td>
                    <td><?= htmlspecialchars($baris['spesialisasi']) ?></td>
                    <td><?= htmlspecialchars($baris['pendidikan_terakhir']) ?></td>
                    <td><a href="jadwal.php?aksi=pesan&id_jadwal=<?= $baris['id_jadwal'] ?>" class="tombol">Pesan Jadwal</a></td>
                </tr>
            <?php } ?>
            <?php if (!$daftar) { ?><tr><td colspan="6" class="text-center text-muted">Belum ada jadwal konselor yang tersedia. Coba lagi nanti.</td></tr><?php } ?>
            </tbody>
        </table>
    </div>

<?php } else { ?>
    <div class="kartu max-w-2xl">
        <h1 class="judul mb-1">Buat Janji Konseling</h1>
        <p class="text-muted mb-4">
            <?= $jadwal['tanggal'] ?>, <?= substr($jadwal['jam_mulai'], 0, 5) ?> - <?= substr($jadwal['jam_selesai'], 0, 5) ?>
            &bull; Konselor <?= htmlspecialchars($jadwal['spesialisasi']) ?>
        </p>
        <?php if ($error) { ?>
            <div class="alert alert-error"><ul class="list-disc ml-5"><?php foreach ($error as $pesan_error) { ?><li><?= htmlspecialchars($pesan_error) ?></li><?php } ?></ul></div>
        <?php } ?>
        <form method="POST" action="jadwal.php?aksi=pesan&id_jadwal=<?= $id_jadwal ?>" class="space-y-4">
            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
            <div>
                <label class="label" for="id_layanan">Layanan</label>
                <select class="input" id="id_layanan" name="id_layanan" required>
                    <option value="">-- Pilih --</option>
                    <?php foreach ($layanan as $baris) { ?>
                        <option value="<?= $baris['id_layanan'] ?>" <?= $form['id_layanan'] == $baris['id_layanan'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($baris['nama_layanan']) ?> (<?= $baris['durasi_menit'] ?> menit)
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label class="label" for="keluhan_awal">Keluhan Awal</label>
                <textarea class="input" id="keluhan_awal" name="keluhan_awal" rows="4" maxlength="255" required><?= htmlspecialchars($form['keluhan_awal']) ?></textarea>
                <p class="bantuan">Ceritakan singkat apa yang ingin dibicarakan.</p>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="submit" class="tombol">Ajukan Janji</button>
                <a href="jadwal.php" class="tombol bg-neutral">Batal</a>
            </div>
        </form>
    </div>
<?php } ?>
<?php include '../layout/bawah.php'; ?>
