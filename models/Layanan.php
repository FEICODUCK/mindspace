<?php
class Layanan extends Model
{
    const METODE = ['Tatap Muka', 'Online'];

    protected static string $table = 'Layanan';
    protected static string $pk = 'id_layanan';
    protected static string $prefix = 'LYN-';
    protected static array $fillable = ['nama_layanan', 'durasi_menit', 'metode_layanan'];
    protected static string $orderBy = 't.nama_layanan';
}
