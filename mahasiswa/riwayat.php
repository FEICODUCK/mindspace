<?php
// mahasiswa/riwayat.php : riwayat asesmen milik mahasiswa yang login.
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'mahasiswa') { header('Location: ../login.php'); exit; }
$id_mahasiswa = $_SESSION['id_profil'];

$hasil = mysqli_execute_query($koneksi,
    "SELECT ja.id_jawaban, ja.tanggal_pengisian, i.nama_instrumen, ja.skor, ja.interpretasi_hasil
     FROM Jawaban_Asesmen ja
     JOIN Instrumen_Asesmen i ON i.id_instrumen = ja.id_instrumen
     WHERE ja.id_mahasiswa = ?
     ORDER BY ja.tanggal_pengisian DESC, ja.id_jawaban DESC",
    [$id_mahasiswa]);
$daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

$judul = 'Riwayat Asesmen';
include '../layout/atas.php';
?>
<h1 class="judul mb-6">Riwayat Asesmen</h1>
<div class="overflow-x-auto">
    <table class="tabel">
        <thead><tr><th>Tanggal</th><th>Instrumen</th><th>Skor</th><th>Interpretasi</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $baris) { ?>
            <tr>
                <td><?= $baris['tanggal_pengisian'] ?></td>
                <td><?= htmlspecialchars($baris['nama_instrumen']) ?></td>
                <td><?= $baris['skor'] ?></td>
                <td class="max-w-md"><?= htmlspecialchars(mb_strimwidth($baris['interpretasi_hasil'], 0, 80, '...')) ?></td>
                <td><a href="asesmen.php?aksi=hasil&id=<?= $baris['id_jawaban'] ?>" class="tombol">Detail</a></td>
            </tr>
        <?php } ?>
        <?php if (!$daftar) { ?><tr><td colspan="5" class="text-center text-muted">Belum ada asesmen yang diisi.</td></tr><?php } ?>
        </tbody>
    </table>
</div>
<?php include '../layout/bawah.php'; ?>
