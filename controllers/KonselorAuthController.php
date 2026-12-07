<?php
// Masuk KONSELOR (page=auth_konselor). Tidak ada pendaftaran: akun konselor dibuat admin.
class KonselorAuthController extends LoginController
{
    protected string $role = 'konselor';
    protected string $page = 'auth_konselor';
    protected string $heading = 'Login Sebagai Konselor';

    public function __construct()
    {
        parent::__construct();
        $this->links = [
            'Masuk sebagai mahasiswa' => url('auth', 'login'),
        ];
    }
}
