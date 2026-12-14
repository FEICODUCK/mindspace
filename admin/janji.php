<?php
// admin/janji.php : memantau seluruh janji konseling. Admin hanya dapat menghapus janji yang belum punya sesi.
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'admin') { header('Location: ../login.php?sebagai=admin'); exit; }

// ===== 1. HAPUS (POST) =====
if (($_GET['aksi'] ?? '') === 'hapus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_GET['id'] ?? 0);
    try {
        mysqli_execute_query($koneksi, "DELETE FROM Janji_Konseling WHERE id_janji = ?", [$id]);
        $_SESSION['pesan'] = ['Janji berhasil dihapus.', 'ok'];
    } catch (mysqli_sql_exception $e) {
        $kode_error = mysqli_errno($koneksi);   // kode error MySQL (dibaca sebelum rollback)
        if ($kode_error != 1451) throw $e;      // sudah punya sesi
        $_SESSION['pesan'] = ['Janji tidak dapat dihapus karena sudah memiliki sesi konseling.', 'error'];
    }
    header('Location: janji.php');
    exit;
}

// ===== 2. DAFTAR =====
// status janji dihitung dari data: ada catatan = selesai, ada sesi = berlangsung, selain itu = dijadwalkan
$hasil = mysqli_query($koneksi,
    "SELECT j.id_janji, jd.tanggal, jd.jam_mulai, jd.jam_selesai,
            m.nim, k.nomor_izin_praktik, k.spesialisasi, l.nama_layanan, j.keluhan_awal,
            CASE WHEN c.id_catatan IS NOT NULL THEN 'selesai'
                 WHEN s.id_sesi    IS NOT NULL THEN 'berlangsung'
                 ELSE 'dijadwalkan' END AS status_janji
     FROM Janji_Konseling j
     JOIN Mahasiswa m        ON m.id_mahasiswa = j.id_mahasiswa
     JOIN Jadwal_Konselor jd ON jd.id_jadwal   = j.id_jadwal
     JOIN Konselor k         ON k.id_konselor  = jd.id_konselor
     JOIN Layanan l          ON l.id_layanan   = j.id_layanan
     LEFT JOIN Sesi_Konseling s    ON s.id_janji = j.id_janji
     LEFT JOIN Catatan_Konseling c ON c.id_sesi  = s.id_sesi
     ORDER BY jd.tanggal DESC, jd.jam_mulai DESC");
$daftar = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

// ===== TAMPILAN =====
$judul = 'Janji Konseling';
include '../layout/atas.php';
?>
<h1 class="judul mb-6">Janji Konseling</h1>
<div class="overflow-x-auto">
    <table class="tabel">
        <thead><tr><th>Tanggal</th><th>Jam</th><th>Mahasiswa (NIM)</th><th>Konselor</th><th>Layanan</th><th>Keluhan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $baris) { ?>
            <tr>
                <td><?= $baris['tanggal'] ?></td>
                <td><?= substr($baris['jam_mulai'], 0, 5) ?> - <?= substr($baris['jam_selesai'], 0, 5) ?></td>
                <td><?= htmlspecialchars($baris['nim']) ?></td>
                <td><?= htmlspecialchars($baris['nomor_izin_praktik']) ?><br><small class="text-muted"><?= htmlspecialchars($baris['spesialisasi']) ?></small></td>
                <td><?= htmlspecialchars($baris['nama_layanan']) ?></td>
                <td><?= htmlspecialchars(mb_strimwidth($baris['keluhan_awal'], 0, 60, '...')) ?></td>
                <td><span class="badge badge-<?= $baris['status_janji'] ?>"><?= $baris['status_janji'] ?></span></td>
                <td>
                    <?php if ($baris['status_janji'] === 'dijadwalkan') { ?>
                        <form method="POST" action="janji.php?aksi=hapus&id=<?= $baris['id_janji'] ?>" onsubmit="return confirm('Hapus janji ini?')">
                            <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                            <button type="submit" class="tombol bg-bad">Hapus</button>
                        </form>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
        <?php if (!$daftar) { ?><tr><td colspan="8" class="text-center text-muted">Belum ada janji konseling.</td></tr><?php } ?>
        </tbody>
    </table>
</div>
<?php include '../layout/bawah.php'; ?>
