<?php
class KonselorController extends CrudController
{
    protected array $roles = ['admin'];
    protected string $model = Konselor::class;
    protected string $page = 'konselor';
    protected string $label = 'Konselor';
    protected array $fields = [
        'username'            => ['label' => 'Username', 'max' => 255],
        'email'               => ['label' => 'Email', 'type' => 'email', 'max' => 255],
        'password'            => ['label' => 'Password', 'type' => 'password', 'hint' => 'Minimal 6 karakter. Saat mengubah data, kosongkan bila tidak ingin mengganti.'],
        'status_akun'         => ['label' => 'Status Akun', 'type' => 'select', 'options' => ['aktif', 'nonaktif'], 'edit_only' => true, 'default' => 'aktif'],
        'nomor_izin_praktik'  => ['label' => 'Nomor Izin Praktik', 'max' => 255],
        'spesialisasi'        => ['label' => 'Spesialisasi', 'max' => 255],
        'pendidikan_terakhir' => ['label' => 'Pendidikan Terakhir', 'max' => 255],
        'status_konselor'     => ['label' => 'Status Konselor', 'type' => 'select', 'options' => ['aktif', 'nonaktif'], 'edit_only' => true, 'default' => 'aktif'],
    ];
    protected array $columns = [
        'username' => 'Username', 'email' => 'Email', 'nomor_izin_praktik' => 'No. Izin Praktik',
        'spesialisasi' => 'Spesialisasi', 'status_konselor' => 'Status',
    ];
}
