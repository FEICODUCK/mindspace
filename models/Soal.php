<?php
class Soal extends Model
{
    protected static string $table = 'Soal_Asesmen';
    protected static string $pk = 'id_soal';
    protected static string $prefix = 'SOL-';
    protected static array $fillable = ['nomor_urut', 'teks_soal', 'id_instrumen'];
    protected static string $orderBy = 't.nomor_urut';
}
