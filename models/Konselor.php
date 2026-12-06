<?php
class Konselor extends ProfilModel
{
    protected static string $table = 'Konselor';
    protected static string $pk = 'id_konselor';
    protected static string $prefix = 'KSL-';
    protected static array $fillable = ['nomor_izin_praktik', 'spesialisasi', 'pendidikan_terakhir', 'status_konselor', 'id_akun'];
    protected static string $orderBy = 'p.username';
}
