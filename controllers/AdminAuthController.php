<?php
// Masuk ADMIN (page=auth_admin). Tidak ada pendaftaran: akun admin hanya ada lewat database.
class AdminAuthController extends LoginController
{
    protected string $role = 'admin';
    protected string $page = 'auth_admin';
    protected string $heading = 'Masuk Admin';

    public function __construct()
    {
        parent::__construct();
        $this->links = [
            'Masuk sebagai mahasiswa' => url('auth', 'login'),
        ];
    }
}
