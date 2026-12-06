<?php
// Masuk + daftar mandiri untuk MAHASISWA (halaman: page=auth)
class AuthController extends LoginController
{
    protected string $role = 'mahasiswa';
    protected string $page = 'auth';
    protected string $heading = 'Masuk Mahasiswa';

    public function __construct()
    {
        parent::__construct();
        $this->links = [
            'Belum punya akun? Daftar sebagai mahasiswa' => url('auth', 'register'),
        ];
    }

    // pendaftaran mandiri khusus mahasiswa; hak akses tidak bisa dipilih dari form
    public function register(): void
    {
        if ($this->user) $this->redirect('dashboard');

        $fields = array_diff_key(MahasiswaController::FIELDS, ['status_akun' => true]);
        $data = [];
        $errors = [];

        if ($this->isPost()) {
            $data = $this->collect($fields);
            $errors = $this->validate($fields, $data);
            if (!$errors) {
                try {
                    Mahasiswa::create($data);   // status_akun otomatis 'aktif'
                    flash('Pendaftaran berhasil. Silakan masuk.');
                    $this->redirect('auth', 'login');
                } catch (PDOException $e) {
                    $errors[] = $this->dbMessage($e);
                }
            }
        }

        $this->formPage(
            title: 'Daftar Mahasiswa', fields: $fields, row: $data, errors: $errors,
            action: url('auth', 'register'), submit: 'Daftar',
            links: ['Sudah punya akun? Masuk' => url('auth', 'login')]
        );
    }
}
