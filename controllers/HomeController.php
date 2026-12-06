<?php
// Beranda untuk tamu (belum login). Pengguna yang sudah masuk langsung ke dashboard.
class HomeController extends Controller
{
    public function index(): void
    {
        if ($this->user) $this->redirect('dashboard');

        include BASE_PATH . '/views/beranda.php';
    }
}
