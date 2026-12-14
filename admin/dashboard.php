<?php
// admin/dashboard.php : ringkasan data seluruh sistem.
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'admin') { header('Location: ../login.php?sebagai=admin'); exit; }

// ===== DATA =====
// 1) total data
$hasil = mysqli_query($koneksi,
    "SELECT (SELECT COUNT(*) FROM Mahasiswa)        AS mahasiswa,
            (SELECT COUNT(*) FROM Konselor)         AS konselor,
            (SELECT COUNT(*) FROM Layanan)          AS layanan,
            (SELECT COUNT(*) FROM Janji_Konseling)  AS janji");
$total = mysqli_fetch_assoc($hasil);

// 2) jumlah janji per bulan (6 bulan terakhir, dihitung dari tanggal pemesanan)
$hasil = mysqli_query($koneksi,
    "SELECT DATE_FORMAT(tanggal_pemesanan, '%Y-%m') AS bulan, COUNT(*) AS total
     FROM Janji_Konseling
     WHERE tanggal_pemesanan >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 5 MONTH)
     GROUP BY bulan
     ORDER BY bulan");
$per_bulan = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

// 3) jumlah janji per status. Status tidak disimpan di tabel, tetapi dihitung dari kelengkapan data:
//    ada catatan = selesai, ada sesi = berlangsung, selain itu = dijadwalkan
$hasil = mysqli_query($koneksi,
    "SELECT CASE WHEN c.id_catatan IS NOT NULL THEN 'selesai'
                 WHEN s.id_sesi    IS NOT NULL THEN 'berlangsung'
                 ELSE 'dijadwalkan' END AS status_janji,
            COUNT(*) AS total
     FROM Janji_Konseling j
     LEFT JOIN Sesi_Konseling s    ON s.id_janji = j.id_janji
     LEFT JOIN Catatan_Konseling c ON c.id_sesi  = s.id_sesi
     GROUP BY status_janji");
$per_status = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

// 4) 8 janji terbaru
$hasil = mysqli_query($koneksi,
    "SELECT jd.tanggal, jd.jam_mulai, m.nim, k.nomor_izin_praktik, l.nama_layanan,
            CASE WHEN c.id_catatan IS NOT NULL THEN 'selesai'
                 WHEN s.id_sesi    IS NOT NULL THEN 'berlangsung'
                 ELSE 'dijadwalkan' END AS status_janji
     FROM Janji_Konseling j
     JOIN Mahasiswa m       ON m.id_mahasiswa = j.id_mahasiswa
     JOIN Jadwal_Konselor jd ON jd.id_jadwal  = j.id_jadwal
     JOIN Konselor k        ON k.id_konselor  = jd.id_konselor
     JOIN Layanan l         ON l.id_layanan   = j.id_layanan
     LEFT JOIN Sesi_Konseling s    ON s.id_janji = j.id_janji
     LEFT JOIN Catatan_Konseling c ON c.id_sesi  = s.id_sesi
     ORDER BY j.id_janji DESC
     LIMIT 8");
$terbaru = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

$maks_bulan  = $per_bulan ? max(array_column($per_bulan, 'total')) : 1;
$maks_status = $per_status ? max(array_column($per_status, 'total')) : 1;

// ===== TAMPILAN =====
$judul = 'Dashboard';
include '../layout/atas.php';
?>
<section class="flex flex-col items-start md:flex-row md:items-center justify-between gap-6 mb-6 px-8 py-7 bg-brand text-white rounded">
    <div>
        <h2 class="font-display text-2xl font-bold text-white mb-1">Dashboard Administrator MindSpace</h2>
        <p class="text-[.92rem] text-white/85 max-w-[40rem]">Pantau statistik sistem, kelola pengguna, layanan konseling, instrumen asesmen, dan aktivitas konseling secara terpusat.</p>
    </div>
    <a href="janji.php" class="tombol bg-accent text-brand-dark">Monitoring Konseling</a>
</section>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <?php foreach ([
        ['Total Mahasiswa', $total['mahasiswa'], 'graduation-cap'],
        ['Total Konselor', $total['konselor'], 'user-check'],
        ['Total Layanan', $total['layanan'], 'layers'],
        ['Total Janji Konseling', $total['janji'], 'calendar-check'],
    ] as $kartu) { ?>
        <div class="kartu-angka">
            <div>
                <div class="text-muted text-[.85rem]"><?= $kartu[0] ?></div>
                <div class="font-display text-[2rem] font-bold leading-[1.2] text-brand-dark"><?= $kartu[1] ?></div>
            </div>
            <div class="ikon grid place-items-center w-11 h-11 rounded bg-paper text-brand [&_svg]:h-[1.4rem] [&_svg]:w-[1.4rem]"><?= file_get_contents('../assets/icons/' . $kartu[2] . '.svg') ?></div>
        </div>
    <?php } ?>
</div>

<div class="grid lg:grid-cols-[1.4fr_1fr] gap-5 items-start mb-6">
    <div class="kartu">
        <h3 class="font-display font-semibold text-brand-dark mb-4 pb-3 border-b border-line">Janji Konseling per Bulan (6 Bulan Terakhir)</h3>
        <?php if ($per_bulan) { ?>
            <div class="flex flex-col gap-[.9rem]">
                <?php foreach ($per_bulan as $baris) { ?>
                    <div>
                        <div class="flex justify-between text-[.85rem] mb-1"><span><?= $baris['bulan'] ?></span><span><?= $baris['total'] ?> janji</span></div>
                        <div class="h-[.6rem] bg-paper rounded-full overflow-hidden"><div class="h-full bg-brand rounded-full" style="width: <?= round($baris['total'] / $maks_bulan * 100) ?>%"></div></div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <p class="text-center py-6 text-muted">Belum ada janji konseling pada 6 bulan terakhir.</p>
        <?php } ?>
    </div>

    <div class="kartu">
        <h3 class="font-display font-semibold text-brand-dark mb-4 pb-3 border-b border-line">Ringkasan Status Janji</h3>
        <?php if ($per_status) { ?>
            <div class="flex flex-col gap-[.9rem]">
                <?php foreach ($per_status as $baris) { ?>
                    <div>
                        <div class="flex justify-between text-[.85rem] mb-1"><span class="capitalize"><?= $baris['status_janji'] ?></span><span><?= $baris['total'] ?></span></div>
                        <div class="h-[.6rem] bg-paper rounded-full overflow-hidden"><div class="h-full bg-accent rounded-full" style="width: <?= round($baris['total'] / $maks_status * 100) ?>%"></div></div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <p class="text-center py-6 text-muted">Belum ada data janji.</p>
        <?php } ?>
    </div>
</div>

<div class="kartu">
    <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-line">
        <h3 class="font-display font-semibold text-brand-dark">Janji Konseling Terbaru</h3>
        <a href="janji.php" class="tombol">Lihat Semua</a>
    </div>
    <?php if ($terbaru) { ?>
        <div class="overflow-x-auto">
            <table class="tabel">
                <thead><tr><th>Tanggal</th><th>Jam</th><th>Mahasiswa (NIM)</th><th>Konselor (No. Izin)</th><th>Layanan</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($terbaru as $baris) { ?>
                    <tr>
                        <td><?= $baris['tanggal'] ?></td>
                        <td><?= substr($baris['jam_mulai'], 0, 5) ?></td>
                        <td><?= htmlspecialchars($baris['nim']) ?></td>
                        <td><?= htmlspecialchars($baris['nomor_izin_praktik']) ?></td>
                        <td><?= htmlspecialchars($baris['nama_layanan']) ?></td>
                        <td><span class="badge badge-<?= $baris['status_janji'] ?>"><?= $baris['status_janji'] ?></span></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p class="text-center py-6 text-muted">Belum ada janji konseling.</p>
    <?php } ?>
</div>
<?php include '../layout/bawah.php'; ?>
