<?php
class Janji extends Model
{
    // perubahan status yang diizinkan per hak akses: status_sekarang => [status_berikutnya]
    private const OLEH_KONSELOR = [
        'menunggu'     => ['dikonfirmasi', 'ditolak'],
        'dikonfirmasi' => ['selesai', 'dibatalkan'],
    ];
    const TRANSISI = [
        'admin'     => self::OLEH_KONSELOR,
        'konselor'  => self::OLEH_KONSELOR,
        'mahasiswa' => ['menunggu' => ['dibatalkan'], 'dikonfirmasi' => ['dibatalkan']],
    ];
    const AKSI = [ // status tujuan => [label tombol, warna]
        'dikonfirmasi' => ['Konfirmasi', 'green'],
        'ditolak'      => ['Tolak', 'red'],
        'selesai'      => ['Tandai Selesai', 'brand'],
        'dibatalkan'   => ['Batalkan', 'red'],
    ];

    protected static string $table = 'Janji_Konseling';
    protected static string $pk = 'id_janji';
    protected static string $prefix = 'JNJ-';
    protected static array $fillable = ['tanggal_pemesanan', 'keluhan_awal', 'status_janji', 'id_mahasiswa', 'id_jadwal', 'id_layanan'];
    protected static string $orderBy = 'j.tanggal DESC, j.jam_mulai DESC';

    protected static function baseSql(): string
    {
        return 'SELECT t.*, pm.username AS mahasiswa, m.nim, j.tanggal, j.jam_mulai, j.jam_selesai,
                       j.id_konselor, pk.username AS konselor, k.spesialisasi, l.nama_layanan, l.metode_layanan,
                       s.id_sesi, s.status_sesi
                FROM Janji_Konseling t
                JOIN Mahasiswa m ON m.id_mahasiswa = t.id_mahasiswa
                JOIN Pengguna pm ON pm.id_akun = m.id_akun
                JOIN Jadwal_Konselor j ON j.id_jadwal = t.id_jadwal
                JOIN Konselor k ON k.id_konselor = j.id_konselor
                JOIN Pengguna pk ON pk.id_akun = k.id_akun
                JOIN Layanan l ON l.id_layanan = t.id_layanan
                LEFT JOIN Sesi_Konseling s ON s.id_janji = t.id_janji';
    }

    // janji aktif terdekat (menunggu / dikonfirmasi) yang tanggalnya belum lewat
    public static function upcoming(array $where = []): ?array
    {
        $rows = array_filter(
            static::all($where),
            fn($r) => in_array($r['status_janji'], ['menunggu', 'dikonfirmasi'], true) && $r['tanggal'] >= date('Y-m-d')
        );
        usort($rows, fn($a, $b) => [$a['tanggal'], $a['jam_mulai']] <=> [$b['tanggal'], $b['jam_mulai']]);
        return $rows[0] ?? null;
    }

    // jumlah janji per bulan untuk N bulan terakhir (bulan tanpa janji tetap muncul dengan nilai 0)
    public static function perBulan(int $months = 6): array
    {
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $first = new DateTimeImmutable('first day of this month');
        $from = $first->modify('-' . ($months - 1) . ' months');

        $rows = static::run(
            "SELECT DATE_FORMAT(j.tanggal, '%Y-%m') AS ym, COUNT(*) AS total
             FROM Janji_Konseling t JOIN Jadwal_Konselor j ON j.id_jadwal = t.id_jadwal
             WHERE j.tanggal >= :dari GROUP BY ym",
            ['dari' => $from->format('Y-m-d')]
        )->fetchAll(PDO::FETCH_KEY_PAIR);

        $result = [];
        for ($i = 0; $i < $months; $i++) {
            $m = $from->modify("+$i months");
            $result[] = ['bulan' => $namaBulan[(int) $m->format('n') - 1] . ' ' . $m->format('Y'), 'total' => (int) ($rows[$m->format('Y-m')] ?? 0)];
        }
        return $result;
    }

    // jumlah janji per status
    public static function ringkasanStatus(): array
    {
        return static::run('SELECT status_janji, COUNT(*) AS total FROM Janji_Konseling GROUP BY status_janji ORDER BY total DESC')->fetchAll();
    }

    public static function nextStatuses(string $role, string $status): array
    {
        return self::TRANSISI[$role][$status] ?? [];
    }

    // memesan jadwal: jadwal "diklaim" secara atomik agar tidak bisa dipesan dua orang sekaligus
    public static function book(array $data): string
    {
        return static::transaction(function () use ($data) {
            $claimed = static::run(
                "UPDATE Jadwal_Konselor SET status_jadwal = 'dipesan' WHERE id_jadwal = :id AND status_jadwal = 'tersedia'",
                ['id' => $data['id_jadwal']]
            );
            if ($claimed->rowCount() === 0) {
                throw new RuntimeException('Jadwal tersebut baru saja dipesan orang lain. Silakan pilih jadwal lain.');
            }
            return static::create($data + ['status_janji' => 'menunggu', 'tanggal_pemesanan' => date('Y-m-d')]);
        });
    }

    public static function setStatus(string $id, string $status): void
    {
        $row = static::find($id);
        static::transaction(function () use ($id, $status, $row) {
            static::update($id, ['status_janji' => $status]);
            if (in_array($status, ['ditolak', 'dibatalkan'], true)) {
                static::releaseSchedule($row['id_jadwal']);
            }
        });
    }

    // hapus janji (admin) dan bebaskan kembali jadwalnya
    public static function remove(string $id): void
    {
        $row = static::find($id);
        static::transaction(function () use ($id, $row) {
            static::delete($id);
            static::releaseSchedule($row['id_jadwal']);
        });
    }

    private static function releaseSchedule(string $idJadwal): void
    {
        static::run("UPDATE Jadwal_Konselor SET status_jadwal = 'tersedia' WHERE id_jadwal = :id", ['id' => $idJadwal]);
    }
}
