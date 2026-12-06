<?php
// dipakai router untuk halaman yang tidak ditemukan / error server
class ErrorController extends Controller
{
    public function notFound(): void
    {
        $this->abort(404, 'Halaman tidak ditemukan.');
    }

    public function serverError(): void
    {
        $this->abort(500, 'Terjadi kesalahan pada server. Silakan coba lagi.');
    }
}
