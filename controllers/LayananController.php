<?php
class LayananController extends CrudController
{
    protected array $roles = ['admin'];
    protected string $model = Layanan::class;
    protected string $page = 'layanan';
    protected string $label = 'Layanan';
    protected array $fields = [
        'nama_layanan'   => ['label' => 'Nama Layanan', 'max' => 255],
        'durasi_menit'   => ['label' => 'Durasi (menit)', 'type' => 'number', 'min' => 5, 'max' => 480],
        'metode_layanan' => ['label' => 'Metode', 'type' => 'select', 'options' => Layanan::METODE],
    ];
    protected array $columns = ['nama_layanan' => 'Nama Layanan', 'durasi_menit' => 'Durasi (menit)', 'metode_layanan' => 'Metode'];
}
