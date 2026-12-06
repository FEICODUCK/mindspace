<?php
// Sesi dibuat dari janji yang sudah dikonfirmasi: index.php?page=sesi&action=create&janji=ID
class SesiController extends CrudController
{
    protected array $roles = ['konselor'];
    protected string $model = Sesi::class;
    protected string $page = 'sesi';
    protected string $label = 'Sesi Konseling';
    protected array $carry = ['janji'];
    protected bool $canCreate = false;   // dibuat lewat tombol "Buat Sesi" di Janji Masuk
    protected array $fields = [
        'waktu_mulai'      => ['label' => 'Waktu Mulai', 'type' => 'time'],
        'waktu_selesai'    => ['label' => 'Waktu Selesai', 'type' => 'time'],
        'metode_konseling' => ['label' => 'Metode', 'type' => 'select', 'options' => Layanan::METODE],
        'status_sesi'      => ['label' => 'Status Sesi', 'type' => 'select', 'options' => Sesi::STATUS],
    ];
    protected array $columns = [
        'tanggal' => 'Tanggal', 'mahasiswa' => 'Mahasiswa', 'waktu_mulai' => 'Mulai',
        'waktu_selesai' => 'Selesai', 'metode_konseling' => 'Metode', 'status_sesi' => 'Status',
    ];
    private ?array $janji = null;

    // hanya sesi milik konselor yang login
    protected function filter(): array { return ['j.id_konselor' => $this->profileId()]; }

    private function janji(): array
    {
        if ($this->janji) return $this->janji;

        $janji = Janji::find($_GET['janji'] ?? '', $this->filter()) ?? $this->abort(404, 'Janji tidak ditemukan.');
        if (!in_array($janji['status_janji'], ['dikonfirmasi', 'selesai'], true) || $janji['id_sesi']) {
            flash('Sesi hanya dapat dibuat sekali untuk janji yang sudah dikonfirmasi.', 'error');
            $this->redirect('janji');
        }
        return $this->janji = $janji;
    }

    protected function fixed(): array { return ['id_janji' => $this->janji()['id_janji']]; }

    // waktu & metode diisi otomatis dari jadwal dan layanan pada janji
    protected function defaults(): array
    {
        $janji = $this->janji();
        return [
            'waktu_mulai'      => $janji['jam_mulai'],
            'waktu_selesai'    => $janji['jam_selesai'],
            'metode_konseling' => $janji['metode_layanan'],
            'status_sesi'      => 'dijadwalkan',
        ];
    }

    protected function check(array $data): array
    {
        $invalid = $data['waktu_mulai'] !== '' && $data['waktu_selesai'] !== '' && $data['waktu_selesai'] <= $data['waktu_mulai'];
        return $invalid ? ['Waktu selesai harus lebih besar dari waktu mulai.'] : [];
    }

    protected function extraActions(array $row): array
    {
        return [$row['id_catatan']
            ? $this->link('Lihat Catatan', url('catatan', 'edit', ['id' => $row['id_catatan']]), 'accent')
            : $this->link('Tulis Catatan', url('catatan', 'create', ['sesi' => $row['id_sesi']]), 'accent')];
    }
}
