<?php
// Janji dipakai bersama: mahasiswa memesan & membatalkan, konselor mengonfirmasi/menolak/menyelesaikan,
// admin memantau dan dapat menghapus.
class JanjiController extends Controller
{
    protected array $roles = ['admin', 'konselor', 'mahasiswa'];

    public function index(): void
    {
        $role = $this->user['role'];
        $columns = ['tanggal' => 'Tanggal', 'jam_mulai' => 'Jam', 'nama_layanan' => 'Layanan', 'keluhan_awal' => 'Keluhan', 'status_janji' => 'Status'];
        if ($role !== 'mahasiswa') $columns = ['mahasiswa' => 'Mahasiswa'] + $columns;
        if ($role !== 'konselor')  $columns = ['konselor' => 'Konselor'] + $columns;

        $this->listPage(
            $role === 'mahasiswa' ? 'Janji Saya' : 'Janji Konseling',
            Janji::all($this->scope()),
            $columns,
            fn($row) => $this->actionsFor($row)
        );
    }

    // ---------- mahasiswa: memesan janji (dibuka dari tombol "Pesan Jadwal" di menu Jadwal Konselor) ----------
    public function create(): void
    {
        $this->authorize('mahasiswa');
        $fields = $this->bookingFields();
        if (!$fields['id_jadwal']['options']) {
            flash('Belum ada jadwal konselor yang tersedia. Coba lagi nanti.', 'error');
            $this->redirect('janji');
        }
        // datang dari halaman Jadwal Konselor: jadwal yang diklik langsung terpilih
        $pilih = is_string($_GET['jadwal'] ?? null) ? $_GET['jadwal'] : '';
        $this->bookingForm($fields, isset($fields['id_jadwal']['options'][$pilih]) ? ['id_jadwal' => $pilih] : [], []);
    }

    public function store(): void
    {
        $this->authorize('mahasiswa');
        $this->requirePost();

        $fields = $this->bookingFields();
        $data = $this->collect($fields);
        $errors = $this->validate($fields, $data);

        if (!$errors) {
            try {
                Janji::book($data + ['id_mahasiswa' => $this->profileId()]);
                flash('Janji berhasil diajukan. Tunggu konfirmasi dari konselor.');
                $this->redirect('janji');
            } catch (RuntimeException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $this->bookingForm($this->bookingFields(), $data, $errors);
    }

    // ---------- ubah status (POST) ----------
    public function status(): void
    {
        $this->requirePost();
        $janji = $this->mine();
        $to = $_GET['to'] ?? '';

        if (in_array($to, Janji::nextStatuses($this->user['role'], $janji['status_janji']), true)) {
            Janji::setStatus($janji['id_janji'], $to);
            flash('Status janji diubah menjadi ' . $to . '.');
        } else {
            flash('Perubahan status tidak diizinkan.', 'error');
        }
        $this->redirect('janji');
    }

    // ---------- admin: hapus ----------
    public function delete(): void
    {
        $this->authorize('admin');
        $this->requirePost();
        try {
            Janji::remove($this->mine()['id_janji']);
            flash('Janji berhasil dihapus.');
        } catch (PDOException $e) {
            flash($this->dbMessage($e), 'error');
        }
        $this->redirect('janji');
    }

    // ---------- helper ----------
    // batas data yang boleh dilihat tiap hak akses
    private function scope(): array
    {
        return match ($this->user['role']) {
            'konselor'  => ['j.id_konselor' => $this->profileId()],
            'mahasiswa' => ['t.id_mahasiswa' => $this->profileId()],
            default     => [],
        };
    }

    private function mine(): array
    {
        return Janji::find($this->id(), $this->scope()) ?? $this->abort(404, 'Janji tidak ditemukan.');
    }

    private function actionsFor(array $row): array
    {
        $role = $this->user['role'];
        $id = ['id' => $row['id_janji']];
        $actions = [];

        foreach (Janji::nextStatuses($role, $row['status_janji']) as $next) {
            [$label, $color] = Janji::AKSI[$next];
            $actions[] = $this->button($label, url('janji', 'status', $id + ['to' => $next]), $color, "$label janji ini?");
        }
        if ($role === 'konselor' && in_array($row['status_janji'], ['dikonfirmasi', 'selesai'], true) && !$row['id_sesi']) {
            $actions[] = $this->link('Buat Sesi', url('sesi', 'create', ['janji' => $row['id_janji']]), 'accent');
        }
        if ($role === 'admin') {
            $actions[] = $this->button('Hapus', url('janji', 'delete', $id), 'gray', 'Hapus janji ini?');
        }
        return $actions;
    }

    private function bookingFields(): array
    {
        $jadwal = [];
        foreach (Jadwal::available() as $j) {
            $jadwal[$j['id_jadwal']] = sprintf('%s, %s-%s | %s (%s)', $j['tanggal'],
                substr($j['jam_mulai'], 0, 5), substr($j['jam_selesai'], 0, 5), $j['konselor'], $j['spesialisasi']);
        }
        $layanan = [];
        foreach (Layanan::all() as $l) {
            $layanan[$l['id_layanan']] = "{$l['nama_layanan']} ({$l['durasi_menit']} menit, {$l['metode_layanan']})";
        }

        return [
            'id_jadwal'    => ['label' => 'Jadwal Konselor', 'type' => 'select', 'options' => $jadwal],
            'id_layanan'   => ['label' => 'Layanan', 'type' => 'select', 'options' => $layanan],
            'keluhan_awal' => ['label' => 'Keluhan Awal', 'type' => 'textarea', 'max' => 255, 'hint' => 'Ceritakan singkat apa yang ingin dibicarakan.'],
        ];
    }

    private function bookingForm(array $fields, array $row, array $errors): void
    {
        $this->formPage(
            title: 'Buat Janji Konseling', fields: $fields, row: $row, errors: $errors,
            action: url('janji', 'store'), cancelUrl: url('janji'), submit: 'Ajukan Janji'
        );
    }
}
