<?php
// Mahasiswa dan Konselor sama-sama = akun (Pengguna) + data profil.
// Class ini menyimpan/mengubah/menghapus keduanya dalam satu transaksi.
abstract class ProfilModel extends Model
{
    protected static function baseSql(): string
    {
        return 'SELECT t.*, p.username, p.email, p.status_akun, p.tanggal_daftar
                FROM `' . static::$table . '` t
                JOIN Pengguna p ON p.id_akun = t.id_akun';
    }

    public static function create(array $data): string
    {
        return static::transaction(function () use ($data) {
            $data['id_akun'] = Pengguna::register($data);
            return parent::create($data);
        });
    }

    public static function update(string $id, array $data): void
    {
        $row = static::find($id);
        static::transaction(function () use ($id, $data, $row) {
            Pengguna::edit($row['id_akun'], $data);
            parent::update($id, $data);
        });
    }

    public static function delete(string $id): void
    {
        $row = static::find($id);
        static::transaction(function () use ($id, $row) {
            parent::delete($id);
            Pengguna::delete($row['id_akun']);
        });
    }
}
