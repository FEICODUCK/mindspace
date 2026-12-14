<?php
// konselor/janji.php : daftar janji dari mahasiswa pada jadwal milik konselor yang login.
// Dari sini konselor membuat sesi (tombol "Buat Sesi" -> sesi.php).
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'konselor') { header('Location: ../login.php?sebagai=konselor'); exit; }
$id_konselor = $_SESSION['id_profil'];

// status janji dihitung dari data: ada catatan = selesai, ada sesi = berlangsung, selain itu = dijadwalkan
$hasil = mysqli_execute_query($koneksi,
    "SELECT j.id_janji, jd.tanggal, jd.jam_mulai, jd.jam_selesai, m.nim, m.fakultas,
            l.nama_layanan, j.keluhan_awal, s.id_sesi,
            CASE WHEN c.id_catatan IS NOT NULL THEN 'selesai'
                 WHEN s.id_sesi    IS NOT NULL THEN 'berlangsung'
                 ELSE 'dijadwalkan' END AS status_janji
     FROM Janji_Konseling j
     JOIN Jadwal_Konselor jd ON jd.id_jadwal   = j.id_jadwal
     JOIN Mahasiswa m        ON m.id_mahasiswa = j.id_mahasiswa
     JOIN Layanan l          ON l.id_layanan   = j.id_layanan
     LEFT JOIN Sesi_Konseling s    ON s.id_janji = j.id_janji
     LEFT JOIN Catatan_Konseling c ON c.id_sesi  = s.id_sesi
     WHERE jd.id_konselor = ?
     ORDER BY jd.tanggal DESC, jd.jam_mulai DESC",
    [$id_konselor]);
$daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

$judul = 'Janji Masuk';
include '../layout/atas.php';
?>
<h1 class="judul mb-6">Janji Masuk</h1>
<div class="overflow-x-auto">
    <table class="tabel">
        <thead><tr><th>Tanggal</th><th>Jam</th><th>Mahasiswa</th><th>Layanan</th><th>Keluhan Awal</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $baris) { ?>
            <tr>
                <td><?= $baris['tanggal'] ?></td>
                <td><?= substr($baris['jam_mulai'], 0, 5) ?> - <?= substr($baris['jam_selesai'], 0, 5) ?></td>
                <td>NIM <?= htmlspecialchars($baris['nim']) ?><br><small class="text-muted"><?= htmlspecialchars($baris['fakultas']) ?></small></td>
                <td><?= htmlspecialchars($baris['nama_layanan']) ?></td>
                <td><?= htmlspecialchars($baris['keluhan_awal']) ?></td>
                <td><span class="badge badge-<?= $baris['status_janji'] ?>"><?= $baris['status_janji'] ?></span></td>
                <td>
                    <?php if (!$baris['id_sesi']) { ?>
                        <a href="sesi.php?aksi=tambah&id_janji=<?= $baris['id_janji'] ?>" class="tombol bg-accent text-brand-dark">Buat Sesi</a>
                    <?php } else { ?>
                        <a href="sesi.php" class="tombol bg-neutral">Lihat Sesi</a>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        <?php if (!$daftar) { ?><tr><td colspan="7" class="text-center text-muted">Belum ada janji masuk.</td></tr><?php } ?>
        </tbody>
    </table>
</div>
<?php include '../layout/bawah.php'; ?>
