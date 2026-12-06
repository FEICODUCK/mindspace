<?php
// Dashboard per hak akses: tiap role punya view sendiri di views/dashboard/.
class DashboardController extends Controller
{
    protected array $roles = ['admin', 'konselor', 'mahasiswa'];

    public function index(): void
    {
        $role = $this->user['role'];
        $data = match ($role) {
            'admin'     => $this->admin(),
            'konselor'  => $this->konselor(),
            'mahasiswa' => $this->mahasiswa(),
        };
        $this->render("dashboard/$role", ['title' => 'Dashboard'] + $data);
    }

    private function admin(): array
    {
        return [
            'totalMahasiswa' => Mahasiswa::count(),
            'totalKonselor'  => Konselor::count(),
            'totalLayanan'   => Layanan::count(),
            'totalJanji'     => Janji::count(),
            'monthlyStats'   => Janji::perBulan(6),
            'statusSummary'  => Janji::ringkasanStatus(),
            'recentActivity' => array_slice(Janji::all(), 0, 8),
        ];
    }

    private function konselor(): array
    {
        $id = $this->profileId();
        return [
            'konselor'     => Konselor::find($id),
            'jadwalHariIni' => Jadwal::count(['t.id_konselor' => $id, 't.tanggal' => date('Y-m-d')]),
            'totalJanji'   => Janji::count(['j.id_konselor' => $id]),
            'sesiSelesai'  => Sesi::count(['j.id_konselor' => $id, 't.status_sesi' => 'selesai']),
            'upcoming'     => Janji::upcoming(['j.id_konselor' => $id]),
            'aktivitas'    => array_slice(Janji::all(['j.id_konselor' => $id]), 0, 5),
        ];
    }

    private function mahasiswa(): array
    {
        $id = $this->profileId();
        return [
            'mahasiswa'    => Mahasiswa::find($id),
            'totalJanji'   => Janji::count(['t.id_mahasiswa' => $id]),
            'totalAsesmen' => Jawaban::count(['t.id_mahasiswa' => $id]),
            'totalSesi'    => Sesi::count(['jk.id_mahasiswa' => $id]),
            'upcoming'     => Janji::upcoming(['t.id_mahasiswa' => $id]),
        ];
    }
}
