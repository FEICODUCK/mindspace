<?php
// Soal selalu berada di bawah satu instrumen: index.php?page=soal&instrumen=ID
class SoalController extends CrudController
{
    protected array $roles = ['admin'];
    protected string $model = Soal::class;
    protected string $page = 'soal';
    protected string $label = 'Soal';
    protected array $carry = ['instrumen'];
    protected array $fields = [
        'nomor_urut' => ['label' => 'Nomor Urut', 'type' => 'number', 'min' => 1],
        'teks_soal'  => ['label' => 'Teks Soal', 'type' => 'textarea', 'max' => 255,
                         'hint' => 'Mahasiswa menjawab dengan skala: 0 (tidak pernah) sampai 3 (hampir selalu).'],
    ];
    protected array $columns = ['nomor_urut' => 'No', 'teks_soal' => 'Teks Soal'];
    private ?array $instrumen = null;

    private function instrumen(): array
    {
        return $this->instrumen ??= Instrumen::find($_GET['instrumen'] ?? '')
            ?? $this->abort(404, 'Instrumen tidak ditemukan.');
    }

    protected function fixed(): array { return ['id_instrumen' => $this->instrumen()['id_instrumen']]; }
    protected function title(): string { return 'Soal: ' . $this->instrumen()['nama_instrumen']; }
    protected function headerLinks(): array { return ['Kembali ke Instrumen' => url('instrumen')]; }
    protected function defaults(): array { return ['nomor_urut' => Soal::count($this->filter()) + 1]; }
}
