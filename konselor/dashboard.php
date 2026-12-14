<?php
// konselor/dashboard.php : ringkasan jadwal, janji, dan sesi milik konselor yang login.
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'konselor') { header('Location: ../login.php?sebagai=konselor'); exit; }
$id_konselor = $_SESSION['id_profil'];

// ===== DATA =====
// 1) profil konselor
$hasil    = mysqli_execute_query($koneksi,
    "SELECT nomor_izin_praktik, spesialisasi FROM Konselor WHERE id_konselor = ?", [$id_konselor]);
$konselor = mysqli_fetch_assoc($hasil);

// 2) tiga angka ringkasan
$hasil = mysqli_execute_query($koneksi,
    "SELECT
        (SELECT COUNT(*) FROM Jadwal_Konselor
          WHERE id_konselor = ? AND tanggal = CURDATE()) AS jadwal_hari_ini,
        (SELECT COUNT(*) FROM Janji_Konseling j
          JOIN Jadwal_Konselor jd ON jd.id_jadwal = j.id_jadwal
          WHERE jd.id_konselor = ?) AS total_janji,
        (SELECT COUNT(*) FROM Sesi_Konseling s
          JOIN Janji_Konseling j  ON j.id_janji   = s.id_janji
          JOIN Jadwal_Konselor jd ON jd.id_jadwal = j.id_jadwal
          WHERE jd.id_konselor = ?) AS total_sesi",
    [$id_konselor, $id_konselor, $id_konselor]);
$angka = mysqli_fetch_assoc($hasil);

// 3) janji terdekat yang akan datang
$hasil = mysqli_execute_query($koneksi,
    "SELECT jd.tanggal, jd.jam_mulai, jd.jam_selesai, m.nim, m.fakultas, l.nama_layanan, j.keluhan_awal
     FROM Janji_Konseling j
     JOIN Jadwal_Konselor jd ON jd.id_jadwal   = j.id_jadwal
     JOIN Mahasiswa m        ON m.id_mahasiswa = j.id_mahasiswa
     JOIN Layanan l          ON l.id_layanan   = j.id_layanan
     WHERE jd.id_konselor = ? AND TIMESTAMP(jd.tanggal, jd.jam_mulai) >= NOW()
     ORDER BY jd.tanggal, jd.jam_mulai
     LIMIT 1",
    [$id_konselor]);
$terdekat = mysqli_fetch_assoc($hasil);

// 4) 5 janji terbaru
$hasil = mysqli_execute_query($koneksi,
    "SELECT jd.tanggal, m.nim, l.nama_layanan,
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
     ORDER BY j.id_janji DESC
     LIMIT 5",
    [$id_konselor]);
$terbaru = mysqli_fetch_all($hasil, MYSQLI_ASSOC);

// ===== TAMPILAN =====
$judul = 'Dashboard';
include '../layout/atas.php';
?>
<section class="flex flex-col items-start md:flex-row md:items-center justify-between gap-6 mb-6 px-8 py-7 bg-brand text-white rounded">
    <div>
        <h2 class="font-display text-2xl font-bold text-white mb-1">Selamat Datang, Konselor</h2>
        <p class="text-[.92rem] text-white/85 max-w-[40rem]">
            Spesialisasi: <?= htmlspecialchars($konselor['spesialisasi']) ?> &bull; Izin Praktik: <?= htmlspecialchars($konselor['nomor_izin_praktik']) ?>.
            Kelola jadwal, janji mahasiswa, sesi, dan catatan konseling Anda di sini.
        </p>
    </div>
    <a href="jadwal.php?aksi=tambah" class="tombol bg-accent text-brand-dark">Tambah Jadwal</a>
</section>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <?php foreach ([
        ['Jadwal Hari Ini', $angka['jadwal_hari_ini'], 'calendar-days'],
        ['Total Janji Masuk', $angka['total_janji'], 'inbox'],
        ['Total Sesi Konseling', $angka['total_sesi'], 'messages-square'],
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

<div class="grid lg:grid-cols-[1.4fr_1fr] gap-5 items-start">
    <div class="kartu">
        <div class="flex items-center justify-between gap-3 mb-4 pb-3 border-b border-line">
            <h3 class="font-display font-semibold text-brand-dark">Janji Konseling Terdekat</h3>
            <a href="janji.php" class="tombol">Lihat Daftar Janji</a>
        </div>
        <?php if ($terdekat) { ?>
            <div class="bg-paper border border-line rounded p-[1.1rem] space-y-1 text-[.9rem]">
                <strong class="text-[1.05rem] text-brand-dark">Mahasiswa NIM <?= htmlspecialchars($terdekat['nim']) ?></strong>
                <p class="text-muted"><?= htmlspecialchars($terdekat['fakultas']) ?></p>
                <p class="text-muted">Layanan: <strong><?= htmlspecialchars($terdekat['nama_layanan']) ?></strong></p>
                <p class="text-muted">Waktu: <?= $terdekat['tanggal'] ?> &bull; <?= substr($terdekat['jam_mulai'], 0, 5) ?> - <?= substr($terdekat['jam_selesai'], 0, 5) ?></p>
                <p class="text-muted">Keluhan awal: <?= htmlspecialchars($terdekat['keluhan_awal']) ?></p>
            </div>
        <?php } else { ?>
            <p class="text-center py-6 text-muted">Belum ada janji konseling yang akan datang.</p>
        <?php } ?>
    </div>

    <div class="kartu">
        <h3 class="font-display font-semibold text-brand-dark mb-4 pb-3 border-b border-line">Aktivitas Terbaru</h3>
        <?php if ($terbaru) { ?>
            <div class="flex flex-col gap-3">
                <?php foreach ($terbaru as $baris) { ?>
                    <div class="flex items-center justify-between gap-3 pb-3 border-b border-line last:border-0 last:pb-0">
                        <div>
                            <strong class="text-[.92rem]">NIM <?= htmlspecialchars($baris['nim']) ?></strong>
                            <div class="text-muted text-[.82rem]"><?= htmlspecialchars($baris['nama_layanan']) ?> &bull; <?= $baris['tanggal'] ?></div>
                        </div>
                        <span class="badge badge-<?= $baris['status_janji'] ?>"><?= $baris['status_janji'] ?></span>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <p class="text-center py-6 text-muted">Belum ada aktivitas.</p>
        <?php } ?>
    </div>
</div>
<?php include '../layout/bawah.php'; ?>
