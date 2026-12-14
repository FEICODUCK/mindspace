<?php
// admin/hasil_asesmen.php : melihat seluruh hasil asesmen yang diisi mahasiswa.
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'admin') { header('Location: ../login.php?sebagai=admin'); exit; }

$hasil = mysqli_query($koneksi,
    "SELECT ja.tanggal_pengisian, m.nim, m.fakultas, i.nama_instrumen, ja.skor, ja.interpretasi_hasil
     FROM Jawaban_Asesmen ja
     JOIN Mahasiswa m         ON m.id_mahasiswa = ja.id_mahasiswa
     JOIN Instrumen_Asesmen i ON i.id_instrumen = ja.id_instrumen
     ORDER BY ja.tanggal_pengisian DESC, ja.id_jawaban DESC");
$daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

$judul = 'Hasil Asesmen';
include '../layout/atas.php';
?>
<h1 class="judul mb-6">Hasil Asesmen Mahasiswa</h1>
<div class="overflow-x-auto">
    <table class="tabel">
        <thead><tr><th>Tanggal</th><th>Mahasiswa (NIM)</th><th>Fakultas</th><th>Instrumen</th><th>Skor</th><th>Interpretasi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $baris) { ?>
            <tr>
                <td><?= $baris['tanggal_pengisian'] ?></td>
                <td><?= htmlspecialchars($baris['nim']) ?></td>
                <td><?= htmlspecialchars($baris['fakultas']) ?></td>
                <td><?= htmlspecialchars($baris['nama_instrumen']) ?></td>
                <td><?= $baris['skor'] ?></td>
                <td class="max-w-md"><?= htmlspecialchars($baris['interpretasi_hasil']) ?></td>
            </tr>
        <?php } ?>
        <?php if (!$daftar) { ?><tr><td colspan="6" class="text-center text-muted">Belum ada hasil asesmen.</td></tr><?php } ?>
        </tbody>
    </table>
</div>
<?php include '../layout/bawah.php'; ?>
