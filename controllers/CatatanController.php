<?php
// Satu sesi = satu catatan: index.php?page=catatan&action=create&sesi=ID
class CatatanController extends CrudController
{
    protected array $roles = ['konselor'];
    protected string $model = Catatan::class;
    protected string $page = 'catatan';
    protected string $label = 'Catatan Konseling';
    protected array $carry = ['sesi'];
    protected bool $canCreate = false;   // dibuat lewat tombol "Tulis Catatan" di Sesi Konseling
    protected array $fields = [
        'isi_catatan'       => ['label' => 'Isi Catatan', 'type' => 'textarea', 'max' => 255, 'hint' => 'Maksimal 255 karakter (sesuai batas kolom database).'],
        'rekomendasi'       => ['label' => 'Rekomendasi', 'type' => 'textarea', 'max' => 255],
        'tanggal_pembuatan' => ['label' => 'Tanggal Pembuatan', 'type' => 'date'],
    ];
    protected array $columns = [
        'tanggal_sesi' => 'Tanggal Sesi', 'mahasiswa' => 'Mahasiswa', 'isi_catatan' => 'Catatan',
        'rekomendasi' => 'Rekomendasi', 'tanggal_pembuatan' => 'Dibuat',
    ];
    private ?array $sesi = null;

    // hanya catatan dari sesi milik konselor yang login
    protected function filter(): array { return ['j.id_konselor' => $this->profileId()]; }

    private function sesi(): array
    {
        if ($this->sesi) return $this->sesi;

        $sesi = Sesi::find($_GET['sesi'] ?? '', $this->filter()) ?? $this->abort(404, 'Sesi tidak ditemukan.');
        if ($sesi['id_catatan']) {
            flash('Sesi ini sudah memiliki catatan. Ubah catatan yang ada.');
            $this->redirect('catatan', 'edit', ['id' => $sesi['id_catatan']]);
        }
        return $this->sesi = $sesi;
    }

    protected function fixed(): array { return ['id_sesi' => $this->sesi()['id_sesi']]; }
    protected function defaults(): array { $this->sesi(); return ['tanggal_pembuatan' => date('Y-m-d')]; }
}
