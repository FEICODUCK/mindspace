<?php
class Mahasiswa extends ProfilModel
{
    protected static string $table = 'Mahasiswa';
    protected static string $pk = 'id_mahasiswa';
    protected static string $prefix = 'MHS-';
    protected static array $fillable = ['nim', 'fakultas', 'angkatan', 'id_akun'];
    protected static string $orderBy = 'p.username';
}
