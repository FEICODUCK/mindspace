<?php
class InstrumenController extends CrudController
{
    protected array $roles = ['admin'];
    protected string $model = Instrumen::class;
    protected string $page = 'instrumen';
    protected string $label = 'Instrumen Asesmen';
    protected array $fields = [
        'nama_instrumen'   => ['label' => 'Nama Instrumen', 'max' => 255],
        'tujuan_asesmen'   => ['label' => 'Tujuan Asesmen', 'max' => 255],
        'jenis_asesmen'    => ['label' => 'Jenis Asesmen', 'type' => 'select', 'options' => ['Skrining Umum', 'Depresi', 'Kecemasan', 'Stres', 'Lainnya']],
        'status_instrumen' => ['label' => 'Status', 'type' => 'select', 'options' => ['aktif', 'nonaktif'], 'hint' => 'Hanya instrumen aktif yang tampil bagi mahasiswa.'],
    ];
    protected array $columns = [
        'nama_instrumen' => 'Nama', 'jenis_asesmen' => 'Jenis', 'tujuan_asesmen' => 'Tujuan', 'status_instrumen' => 'Status',
    ];

    protected function extraActions(array $row): array
    {
        return [$this->link('Kelola Soal', url('soal', 'index', ['instrumen' => $row['id_instrumen']]), 'accent')];
    }
}
