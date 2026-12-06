<?php
class Jawaban extends Model
{
    // skala jawaban untuk setiap soal (nilai => label)
    const SKALA = [0 => 'Tidak pernah', 1 => 'Beberapa kali', 2 => 'Sering', 3 => 'Hampir selalu'];

    protected static string $table = 'Jawaban_Asesmen';
    protected static string $pk = 'id_jawaban';
    protected static string $prefix = 'JWB-';
    protected static array $fillable = ['tanggal_pengisian', 'skor', 'interpretasi_hasil', 'id_mahasiswa', 'id_instrumen'];
    protected static string $orderBy = 't.tanggal_pengisian DESC, t.id_jawaban';

    protected static function baseSql(): string
    {
        return 'SELECT t.*, i.nama_instrumen, i.jenis_asesmen, pm.username AS mahasiswa, m.nim
                FROM Jawaban_Asesmen t
                JOIN Instrumen_Asesmen i ON i.id_instrumen = t.id_instrumen
                JOIN Mahasiswa m ON m.id_mahasiswa = t.id_mahasiswa
                JOIN Pengguna pm ON pm.id_akun = m.id_akun';
    }

    // $answers = daftar nilai (0-3), satu per soal
    public static function submit(string $idMahasiswa, string $idInstrumen, array $answers): string
    {
        $skor = array_sum($answers);
        $max = count($answers) * max(array_keys(self::SKALA));

        return static::create([
            'tanggal_pengisian'  => date('Y-m-d'),
            'skor'               => $skor,
            'interpretasi_hasil' => self::interpret($skor, $max),
            'id_mahasiswa'       => $idMahasiswa,
            'id_instrumen'       => $idInstrumen,
        ]);
    }

    // interpretasi berdasarkan persentase skor; ini hasil skrining, bukan diagnosis
    public static function interpret(int $skor, int $max): string
    {
        $persen = $max ? round($skor / $max * 100) : 0;
        [$level, $saran] = match (true) {
            $persen < 25 => ['rendah', 'Kondisi Anda tampak baik. Tetap jaga pola tidur, aktivitas, dan relasi sosial.'],
            $persen < 50 => ['ringan', 'Ada beberapa keluhan. Perhatikan pola istirahat dan bicarakan dengan orang terdekat bila berlanjut.'],
            $persen < 75 => ['sedang', 'Keluhan cukup mengganggu. Sebaiknya jadwalkan sesi konseling dengan konselor.'],
            default      => ['tinggi', 'Keluhan Anda cukup berat. Segera jadwalkan konseling dan jangan ragu menghubungi orang terdekat atau layanan darurat setempat bila merasa tidak aman.'],
        };
        return "Skor $skor dari $max ($persen%). Tingkat keluhan: $level. $saran";
    }
}
