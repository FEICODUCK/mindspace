<?php
// Mahasiswa melihat jadwal praktik konselor yang masih tersedia (dibuat konselor di menu Jadwal Praktik),
// lalu memesannya lewat tombol "Pesan Jadwal" yang membuka form janji dengan jadwal terpilih.
class JadwalTersediaController extends Controller
{
    protected array $roles = ['mahasiswa'];

    public function index(): void
    {
        $this->listPage(
            'Jadwal Konselor Tersedia',
            Jadwal::available(),
            [
                'tanggal' => 'Tanggal', 'jam_mulai' => 'Mulai', 'jam_selesai' => 'Selesai',
                'konselor' => 'Konselor', 'spesialisasi' => 'Spesialisasi',
            ],
            fn($row) => [$this->link('Pesan Jadwal', url('janji', 'create', ['jadwal' => $row['id_jadwal']]))]
        );
    }
}
