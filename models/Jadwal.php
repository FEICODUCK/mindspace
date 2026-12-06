<?php
class Jadwal extends Model
{
    protected static string $table = 'Jadwal_Konselor';
    protected static string $pk = 'id_jadwal';
    protected static string $prefix = 'JDW-';
    protected static array $fillable = ['tanggal', 'jam_mulai', 'jam_selesai', 'status_jadwal', 'id_konselor'];
    protected static string $orderBy = 't.tanggal DESC, t.jam_mulai';

    // jadwal yang boleh dipesan mahasiswa
    public static function available(): array
    {
        $sql = "SELECT t.*, p.username AS konselor, k.spesialisasi
                FROM Jadwal_Konselor t
                JOIN Konselor k ON k.id_konselor = t.id_konselor
                JOIN Pengguna p ON p.id_akun = k.id_akun
                WHERE t.status_jadwal = 'tersedia' AND t.tanggal >= CURDATE()
                  AND (t.tanggal > CURDATE() OR t.jam_mulai > CURTIME())
                  AND k.status_konselor = 'aktif' AND p.status_akun = 'aktif'";
        return static::select($sql, [], ' ORDER BY t.tanggal, t.jam_mulai');
    }
}
