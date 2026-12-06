<?php
class Pengguna extends Model
{
    protected static string $table = 'Pengguna';
    protected static string $pk = 'id_akun';
    protected static string $prefix = 'AKN-';
    protected static array $fillable = ['username', 'email', 'password_hash', 'status_akun', 'tanggal_daftar'];

    // daftar akun baru; $data['password'] masih berupa teks biasa
    public static function register(array $data): string
    {
        return static::create([
            'username'       => $data['username'],
            'email'          => $data['email'],
            'password_hash'  => password_hash($data['password'], PASSWORD_DEFAULT),
            'status_akun'    => $data['status_akun'] ?? 'aktif',
            'tanggal_daftar' => date('Y-m-d'),
        ]);
    }

    // ubah akun; password hanya diganti bila diisi
    public static function edit(string $id, array $data): void
    {
        $changes = array_intersect_key($data, array_flip(['username', 'email', 'status_akun']));
        if (($data['password'] ?? '') !== '') {
            $changes['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        static::update($id, $changes);
    }

    // data login + id profil di tabel Admin / Konselor / Mahasiswa
    public static function findForLogin(string $username): ?array
    {
        $sql = 'SELECT t.*, a.id_admin, k.id_konselor, m.id_mahasiswa
                FROM Pengguna t
                LEFT JOIN Admin a     ON a.id_akun = t.id_akun
                LEFT JOIN Konselor k  ON k.id_akun = t.id_akun
                LEFT JOIN Mahasiswa m ON m.id_akun = t.id_akun';
        return static::select($sql, ['t.username' => $username])[0] ?? null;
    }

    // menentukan hak akses akun: [role, id profil] atau null bila akun tidak punya profil
    public static function roleOf(array $account): ?array
    {
        foreach (['admin' => 'id_admin', 'konselor' => 'id_konselor', 'mahasiswa' => 'id_mahasiswa'] as $role => $column) {
            if (!empty($account[$column])) return [$role, $account[$column]];
        }
        return null;
    }
}
