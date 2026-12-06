<?php
class Catatan extends Model
{
    protected static string $table = 'Catatan_Konseling';
    protected static string $pk = 'id_catatan';
    protected static string $prefix = 'CTN-';
    protected static array $fillable = ['isi_catatan', 'rekomendasi', 'tanggal_pembuatan', 'id_sesi'];
    protected static string $orderBy = 't.tanggal_pembuatan DESC';

    protected static function baseSql(): string
    {
        return 'SELECT t.*, pm.username AS mahasiswa, j.tanggal AS tanggal_sesi
                FROM Catatan_Konseling t
                JOIN Sesi_Konseling s ON s.id_sesi = t.id_sesi
                JOIN Janji_Konseling jk ON jk.id_janji = s.id_janji
                JOIN Jadwal_Konselor j ON j.id_jadwal = jk.id_jadwal
                JOIN Mahasiswa m ON m.id_mahasiswa = jk.id_mahasiswa
                JOIN Pengguna pm ON pm.id_akun = m.id_akun';
    }
}
