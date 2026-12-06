<?php
class MahasiswaController extends CrudController
{
    // dipakai juga oleh AuthController::register
    const FIELDS = [
        'username'    => ['label' => 'Username', 'max' => 255],
        'email'       => ['label' => 'Email', 'type' => 'email', 'max' => 255],
        'password'    => ['label' => 'Password', 'type' => 'password', 'hint' => 'Minimal 6 karakter. Saat mengubah data, kosongkan bila tidak ingin mengganti.'],
        'status_akun' => ['label' => 'Status Akun', 'type' => 'select', 'options' => ['aktif', 'nonaktif'], 'edit_only' => true, 'default' => 'aktif'],
        'nim'         => ['label' => 'NIM', 'max' => 20],
        'fakultas'    => ['label' => 'Fakultas', 'max' => 255],
        'angkatan'    => ['label' => 'Angkatan', 'type' => 'number', 'min' => 2000, 'max' => 2100],
    ];

    protected array $roles = ['admin'];
    protected string $model = Mahasiswa::class;
    protected string $page = 'mahasiswa';
    protected string $label = 'Mahasiswa';
    protected array $fields = self::FIELDS;
    protected array $columns = [
        'username' => 'Username', 'email' => 'Email', 'nim' => 'NIM',
        'fakultas' => 'Fakultas', 'angkatan' => 'Angkatan', 'status_akun' => 'Status',
    ];
}
