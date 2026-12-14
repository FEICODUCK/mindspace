<?php
// mahasiswa/janji.php : daftar janji milik mahasiswa yang login. Janji boleh dibatalkan selama belum ada sesi.
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'mahasiswa') { header('Location: ../login.php'); exit; }
$id_mahasiswa = $_SESSION['id_profil'];

// ===== 1. BATALKAN (POST) =====
if (($_GET['aksi'] ?? '') === 'batal' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_GET['id'] ?? 0);
    // hanya janji milik sendiri yang belum punya sesi; jadwalnya otomatis tersedia lagi
    mysqli_execute_query($koneksi,
        "DELETE FROM Janji_Konseling
         WHERE id_janji = ? AND id_mahasiswa = ?
           AND NOT EXISTS (SELECT 1 FROM Sesi_Konseling s WHERE s.id_janji = Janji_Konseling.id_janji)",
        [$id, $id_mahasiswa]);

    if (mysqli_affected_rows($koneksi) === 1) {
        $_SESSION['pesan'] = ['Janji berhasil dibatalkan.', 'ok'];
    } else {
        $_SESSION['pesan'] = ['Janji tidak dapat dibatalkan karena sudah memiliki sesi.', 'error'];
    }
    header('Location: janji.php');
    exit;
}

// ===== 2. DAFTAR =====
// status janji dihitung dari data: ada catatan = selesai, ada sesi = berlangsung, selain itu = dijadwalkan
$hasil = mysqli_execute_query($koneksi,
    "SELECT j.id_janji, jd.tanggal, jd.jam_mulai, jd.jam_selesai, k.spesialisasi,
            l.nama_layanan, s.metode_konseling, j.keluhan_awal,
            CASE WHEN c.id_catatan IS NOT NULL THEN 'selesai'
                 WHEN s.id_sesi    IS NOT NULL THEN 'berlangsung'
                 ELSE 'dijadwalkan' END AS status_janji
     FROM Janji_Konseling j
     JOIN Jadwal_Konselor jd ON jd.id_jadwal  = j.id_jadwal
     JOIN Konselor k         ON k.id_konselor = jd.id_konselor
     JOIN Layanan l          ON l.id_layanan  = j.id_layanan
     LEFT JOIN Sesi_Konseling s    ON s.id_janji = j.id_janji
     LEFT JOIN Catatan_Konseling c ON c.id_sesi  = s.id_sesi
     WHERE j.id_mahasiswa = ?
     ORDER BY jd.tanggal DESC, jd.jam_mulai DESC",
    [$id_mahasiswa]);
$daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

// ===== TAMPILAN =====
$judul = 'Janji Saya';
include '../layout/atas.php';
?>
<div class="flex items-center justify-between mb-6">
    <h1 class="judul">Janji Saya</h1>
    <a href="jadwal.php" class="tombol">Buat Janji Baru</a>
</div>
<div class="overflow-x-auto">
    <table class="tabel">
        <thead><tr><th>Tanggal</th><th>Jam</th><th>Konselor</th><th>Layanan</th><th>Metode</th><th>Keluhan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $baris) { ?>
            <tr>
                <td><?= $baris['tanggal'] ?></td>
                <td><?= substr($baris['jam_mulai'], 0, 5) ?> - <?= substr($baris['jam_selesai'], 0, 5) ?></td>
                <td><?= htmlspecialchars($baris['spesialisasi']) ?></td>
                <td><?= htmlspecialchars($baris['nama_layanan']) ?></td>
                <td><?= $baris['metode_konseling'] ? htmlspecialchars($baris['metode_konseling']) : '<span class="text-muted">-</span>' ?></td>
                <td><?= htmlspecialchars(mb_strimwidth($baris['keluhan_awal'], 0, 60, '...')) ?></td>
                <td><span class="badge badge-<?= $baris['status_janji'] ?>"><?= $baris['status_janji'] ?></span></td>
                <td>
                    <?php if ($baris['status_janji'] === 'dijadwalkan') { ?>
                        <form method="POST" action="janji.php?aksi=batal&id=<?= $baris['id_janji'] ?>" onsubmit="return confirm('Batalkan janji ini?')">
                            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                            <button type="submit" class="tombol bg-bad">Batalkan</button>
                        </form>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        <?php if (!$daftar) { ?><tr><td colspan="8" class="text-center text-muted">Belum ada janji. Pilih jadwal konselor untuk membuat janji.</td></tr><?php } ?>
        </tbody>
    </table>
</div>
<?php include '../layout/bawah.php'; ?>
