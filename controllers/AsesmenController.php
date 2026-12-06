<?php
// Mahasiswa: memilih instrumen, mengisi, melihat hasil & riwayat. Admin: memantau hasil.
class AsesmenController extends Controller
{
    protected array $roles = ['mahasiswa', 'admin'];

    // daftar instrumen aktif
    public function index(): void
    {
        $this->authorize('mahasiswa');
        $this->listPage(
            'Asesmen Kesehatan Mental',
            Instrumen::all(['status_instrumen' => 'aktif']),
            ['nama_instrumen' => 'Instrumen', 'jenis_asesmen' => 'Jenis', 'tujuan_asesmen' => 'Tujuan'],
            fn($row) => [$this->link('Isi Asesmen', url('asesmen', 'isi', ['id' => $row['id_instrumen']]))]
        );
    }

    // form pengisian
    public function isi(): void
    {
        $this->authorize('mahasiswa');
        $this->showForm($this->instrumen(), []);
    }

    // simpan jawaban: setiap soal wajib dijawab, skor = jumlah nilai
    public function kirim(): void
    {
        $this->authorize('mahasiswa');
        $this->requirePost();

        $instrumen = $this->instrumen();
        $given = is_array($_POST['jawaban'] ?? null) ? $_POST['jawaban'] : [];
        $answers = [];
        foreach (Soal::all(['id_instrumen' => $instrumen['id_instrumen']]) as $soal) {
            $value = $given[$soal['id_soal']] ?? null;
            if (!is_string($value) || !ctype_digit($value) || !isset(Jawaban::SKALA[(int) $value])) {
                $this->showForm($instrumen, $given, ['Semua pertanyaan wajib dijawab.']);
                return;
            }
            $answers[] = (int) $value;
        }

        $id = Jawaban::submit($this->profileId(), $instrumen['id_instrumen'], $answers);
        flash('Asesmen berhasil dikirim.');
        $this->redirect('asesmen', 'hasil', ['id' => $id]);
    }

    public function hasil(): void
    {
        $jawaban = Jawaban::find($this->id(), $this->scope()) ?? $this->abort(404, 'Hasil asesmen tidak ditemukan.');
        $this->render('hak_akses/mahasiswa/asesmen_hasil', ['title' => 'Hasil Asesmen', 'jawaban' => $jawaban]);
    }

    // riwayat milik sendiri (mahasiswa) atau seluruh hasil (admin)
    public function riwayat(): void
    {
        $isAdmin = $this->user['role'] === 'admin';
        $columns = ['tanggal_pengisian' => 'Tanggal', 'nama_instrumen' => 'Instrumen', 'skor' => 'Skor', 'interpretasi_hasil' => 'Interpretasi'];
        if ($isAdmin) $columns = ['mahasiswa' => 'Mahasiswa', 'nim' => 'NIM'] + $columns;

        $this->listPage(
            $isAdmin ? 'Hasil Asesmen Mahasiswa' : 'Riwayat Asesmen',
            Jawaban::all($this->scope()),
            $columns,
            fn($row) => [$this->link('Detail', url('asesmen', 'hasil', ['id' => $row['id_jawaban']]))]
        );
    }

    // ---------- helper ----------
    private function scope(): array
    {
        return $this->user['role'] === 'admin' ? [] : ['t.id_mahasiswa' => $this->profileId()];
    }

    private function instrumen(): array
    {
        $instrumen = Instrumen::find($this->id(), ['status_instrumen' => 'aktif'])
            ?? $this->abort(404, 'Instrumen tidak ditemukan atau tidak aktif.');
        if (!Soal::count(['id_instrumen' => $instrumen['id_instrumen']])) {
            flash('Instrumen ini belum memiliki soal.', 'error');
            $this->redirect('asesmen');
        }
        return $instrumen;
    }

    private function showForm(array $instrumen, array $old, array $errors = []): void
    {
        $this->render('hak_akses/mahasiswa/asesmen_form', [
            'title'     => $instrumen['nama_instrumen'],
            'instrumen' => $instrumen,
            'soal'      => Soal::all(['id_instrumen' => $instrumen['id_instrumen']]),
            'old'       => $old,
            'errors'    => $errors,
        ]);
    }
}
