<?php
class Instrumen extends Model
{
    protected static string $table = 'Instrumen_Asesmen';
    protected static string $pk = 'id_instrumen';
    protected static string $prefix = 'INS-';
    protected static array $fillable = ['nama_instrumen', 'tujuan_asesmen', 'jenis_asesmen', 'status_instrumen'];
    protected static string $orderBy = 't.nama_instrumen';

    // soal ikut terhapus; bila instrumen sudah punya jawaban, FK menggagalkan seluruh transaksi
    public static function delete(string $id): void
    {
        static::transaction(function () use ($id) {
            Soal::deleteWhere(['id_instrumen' => $id]);
            parent::delete($id);
        });
    }
}
