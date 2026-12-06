<?php
class Sesi extends Model
{
    const STATUS = ['dijadwalkan', 'berlangsung', 'selesai'];

    protected static string $table = 'Sesi_Konseling';
    protected static string $pk = 'id_sesi';
    protected static string $prefix = 'SES-';
    protected static array $fillable = ['waktu_mulai', 'waktu_selesai', 'metode_konseling', 'status_sesi', 'id_janji'];
    protected static string $orderBy = 'j.tanggal DESC, t.waktu_mulai DESC';

    protected static function baseSql(): string
    {
        return 'SELECT t.*, pm.username AS mahasiswa, j.tanggal, c.id_catatan
                FROM Sesi_Konseling t
                JOIN Janji_Konseling jk ON jk.id_janji = t.id_janji
                JOIN Jadwal_Konselor j ON j.id_jadwal = jk.id_jadwal
                JOIN Mahasiswa m ON m.id_mahasiswa = jk.id_mahasiswa
                JOIN Pengguna pm ON pm.id_akun = m.id_akun
                LEFT JOIN Catatan_Konseling c ON c.id_sesi = t.id_sesi';
    }
}
