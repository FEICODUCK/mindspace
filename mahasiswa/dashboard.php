<?php
// mahasiswa/dashboard.php : ringkasan janji, asesmen, dan sesi milik mahasiswa yang login.
include '../koneksi.php';
if (($_SESSION['peran'] ?? '') !== 'mahasiswa') { header('Location: ../login.php'); exit; }
$id_mahasiswa = $_SESSION['id_profil'];

// ===== DATA =====
// 1) profil mahasiswa
$hasil     = mysqli_execute_query($koneksi,
    "SELECT nim, fakultas, angkatan FROM Mahasiswa WHERE id_mahasiswa = ?", [$id_mahasiswa]);
$mahasiswa = mysqli_fetch_assoc($hasil);

// 2) tiga angka ringkasan
$hasil = mysqli_execute_query($koneksi,
    "SELECT
        (SELECT COUNT(*) FROM Janji_Konseling WHERE id_mahasiswa = ?) AS total_janji,
        (SELECT COUNT(*) FROM Jawaban_Asesmen WHERE id_mahasiswa = ?) AS total_asesmen,
        (SELECT COUNT(*) FROM Sesi_Konseling s
          JOIN Janji_Konseling j ON j.id_janji = s.id_janji
          WHERE j.id_mahasiswa = ?) AS total_sesi",
    [$id_mahasiswa, $id_mahasiswa, $id_mahasiswa]);
$angka = mysqli_fetch_assoc($hasil);

// 3) janji terdekat yang akan datang
$hasil = mysqli_execute_query($koneksi,
    "SELECT jd.tanggal, jd.jam_mulai, jd.jam_selesai, k.spesialisasi, l.nama_layanan
     FROM Janji_Konseling j
     JOIN Jadwal_Konselor jd ON jd.id_jadwal  = j.id_jadwal
     JOIN Konselor k         ON k.id_konselor = jd.id_konselor
     JOIN Layanan l          ON l.id_layanan  = j.id_layanan
     WHERE j.id_mahasiswa = ? AND TIMESTAMP(jd.tanggal, jd.jam_mulai) >= NOW()
     ORDER BY jd.tanggal, jd.jam_mulai
     LIMIT 1",
    [$id_mahasiswa]);
$terdekat = mysqli_fetch_assoc($hasil);

// ===== TAMPILAN =====
$judul = 'Dashboard';
include '../layout/atas.php';
?>
<section class="flex flex-col items-start md:flex-row md:items-center justify-between gap-6 mb-6 px-8 py-7 bg-brand text-white rounded">
    <div>
        <h2 class="font-display text-2xl font-bold text-white mb-1">Halo, <?= htmlspecialchars($mahasiswa['nim']) ?></h2>
        <p class="text-[.92rem] text-white/85 max-w-[40rem]"><?= htmlspecialchars($mahasiswa['fakultas']) ?> &bull; Angkatan <?= $mahasiswa['angkatan'] ?></p>
    </div>
    <a href="jadwal.php" class="tombol bg-accent text-brand-dark">Lihat Jadwal Konselor</a>
</section>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <?php foreach ([
        ['Total Janji Konseling', $angka['total_janji'], 'calendar-clock'],
        ['Asesmen Diselesaikan', $angka['total_asesmen'], 'clipboard-check'],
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
            <h3 class="font-display font-semibold text-brand-dark">Jadwal Konseling Terdekat</h3>
            <a href="janji.php" class="tombol">Lihat Semua</a>
        </div>
        <?php if ($terdekat) { ?>
            <div class="bg-paper border border-line rounded p-[1.1rem] space-y-1 text-[.9rem]">
                <strong class="text-[1.05rem] text-brand-dark"><?= htmlspecialchars($terdekat['nama_layanan']) ?></strong>
                <p class="text-muted">Konselor: <strong><?= htmlspecialchars($terdekat['spesialisasi']) ?></strong></p>
                <p class="text-muted">Waktu: <?= $terdekat['tanggal'] ?> &bull; <?= substr($terdekat['jam_mulai'], 0, 5) ?> - <?= substr($terdekat['jam_selesai'], 0, 5) ?></p>
            </div>
        <?php } else { ?>
            <div class="text-center py-6 text-muted">
                <p class="mb-3">Belum ada jadwal konseling terdekat.</p>
                <a href="jadwal.php" class="tombol">Lihat Jadwal Konselor</a>
            </div>
        <?php } ?>
    </div>

    <div class="kartu">
        <h3 class="font-display font-semibold text-brand-dark mb-4 pb-3 border-b border-line">Akses Cepat</h3>
        <div class="grid grid-cols-2 gap-3">
            <?php foreach ([
                ['jadwal.php', 'calendar-days', 'Jadwal Konselor'],
                ['asesmen.php', 'clipboard-check', 'Isi Asesmen'],
                ['riwayat.php', 'chart-bar', 'Hasil Asesmen'],
                ['janji.php', 'calendar-check', 'Janji Saya'],
            ] as $menu_cepat) { ?>
                <a href="<?= $menu_cepat[0] ?>" class="ikon flex flex-col items-center gap-[.4rem] px-2 py-4 text-center bg-paper border border-line rounded text-brand-dark font-ui font-medium text-sm hover:bg-brand hover:text-white [&_svg]:h-6 [&_svg]:w-6 [&_svg]:text-brand hover:[&_svg]:text-white">
                    <?= file_get_contents('../assets/icons/' . $menu_cepat[1] . '.svg') ?><span><?= $menu_cepat[2] ?></span>
                </a>
            <?php } ?>
        </div>
    </div>
</div>
<?php include '../layout/bawah.php'; ?>
