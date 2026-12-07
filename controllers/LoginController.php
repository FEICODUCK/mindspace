<?php
// Dasar halaman masuk per hak akses. Tiap hak akses punya halaman sendiri (lihat
// AuthController, KonselorAuthController, AdminAuthController) dan HANYA menerima akun
// dengan hak akses tersebut; akun dengan hak akses lain ditolak dengan pesan yang sama
// seperti password salah supaya tidak membocorkan keberadaan akun.
abstract class LoginController extends Controller
{
    protected string $role;        // admin | konselor | mahasiswa
    protected string $page;        // nama halaman di router
    protected string $heading;     // judul form
    protected array $links = [];   // tautan di bawah form [label => url]

    public function login(): void
    {
        if ($this->user) $this->redirect('dashboard');

        $fields = [
            'username' => ['label' => 'Username'],
            'password' => ['label' => 'Password', 'type' => 'password'],
        ];
        $data = ['username' => ''];
        $errors = [];

        if ($this->isPost()) {
            $data = $this->collect($fields);
            $account = Pengguna::findForLogin($data['username']);
            $access = $account ? Pengguna::roleOf($account) : null;

            // password_verify tetap dijalankan walau akun tidak ada, agar waktu respon relatif sama
            $hash = $account['password_hash'] ?? '$2y$10$usesomesillystringforsaltuQyG7mPpm4tFq2d8w0Y5J9o6o6d1u';
            $passwordOk = password_verify($data['password'], $hash);

            if ($account && $access && $access[0] === $this->role
                && $account['status_akun'] === 'aktif' && $passwordOk) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id_akun' => $account['id_akun'], 'username' => $account['username'],
                    'role' => $access[0], 'profile_id' => $access[1],
                ];
                $this->redirect('dashboard');
            }
            $errors[] = 'Username atau password salah, atau akun tidak aktif.';
        }

        $this->renderPage('auth/login', [
            'title' => $this->heading, 'role' => $this->role, 'errors' => $errors,
            'username' => $data['username'], 'action' => url($this->page, 'login'), 'links' => $this->links,
        ]);
    }

    // keluar; setelah itu kembali ke beranda (halaman utama)
    public function logout(): void
    {
        if ($this->isPost()) {
            $_SESSION = [];
            session_regenerate_id(true);
        }
        $this->redirect('beranda');
    }
}
