<?php
class JadwalController extends CrudController
{
    protected array $roles = ['konselor'];
    protected string $model = Jadwal::class;
    protected string $page = 'jadwal';
    protected string $label = 'Jadwal Praktik';
    protected array $fields = [
        'tanggal'       => ['label' => 'Tanggal', 'type' => 'date'],
        'jam_mulai'     => ['label' => 'Jam Mulai', 'type' => 'time'],
        'jam_selesai'   => ['label' => 'Jam Selesai', 'type' => 'time'],
        'status_jadwal' => ['label' => 'Status', 'type' => 'select', 'options' => ['tersedia', 'tidak tersedia']],
    ];
    protected array $columns = ['tanggal' => 'Tanggal', 'jam_mulai' => 'Mulai', 'jam_selesai' => 'Selesai', 'status_jadwal' => 'Status'];

    protected function fixed(): array { return ['id_konselor' => $this->profileId()]; }
    protected function defaults(): array { return ['status_jadwal' => 'tersedia']; }

    protected function guard(array $row): ?string
    {
        return $row['status_jadwal'] === 'dipesan'
            ? 'Jadwal yang sudah dipesan tidak dapat diubah atau dihapus. Kelola lewat menu Janji Masuk.'
            : null;
    }

    protected function check(array $data): array
    {
        $invalid = $data['jam_mulai'] !== '' && $data['jam_selesai'] !== '' && $data['jam_selesai'] <= $data['jam_mulai'];
        return $invalid ? ['Jam selesai harus lebih besar dari jam mulai.'] : [];
    }
}
