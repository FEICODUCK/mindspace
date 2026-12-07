<?php
// Fungsi bantu global yang dipakai controller dan view.

date_default_timezone_set('Asia/Jakarta');
session_start();

// escape output agar aman dari XSS
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// membuat URL ke sebuah halaman: index.php?page=...&action=...
function url(string $page, string $action = 'index', array $params = []): string
{
    // alamat pendek untuk halaman autentikasi (aturannya ada di .htaccess)
    $short = [
        'auth|login' => 'login', 'auth|register' => 'daftar',
        'auth_konselor|login' => 'konselor', 'auth_admin|login' => 'admin',
    ];
    if (!$params && isset($short["$page|$action"])) {
        return $short["$page|$action"];
    }
    return 'index.php?' . http_build_query(['page' => $page, 'action' => $action] + $params);
}

// user yang sedang login: ['id_akun', 'username', 'role', 'profile_id']
function auth(): ?array
{
    return $_SESSION['user'] ?? null;
}

// halaman masuk untuk tiap hak akses (nama page di router)
function login_page(string $role): string
{
    return ['admin' => 'auth_admin', 'konselor' => 'auth_konselor'][$role] ?? 'auth';
}

// ---- ikon (Iconify, set Lucide; berkas SVG lokal di assets/icons) ----
// Ikon disisipkan langsung ke HTML dan mengikuti warna teks (currentColor).
function icon(string $name): string
{
    static $cache = [];
    if (!preg_match('/^[a-z0-9-]+$/', $name)) return '';
    if (!isset($cache[$name])) {
        $file = BASE_PATH . "/assets/icons/$name.svg";
        $svg = is_file($file) ? trim(file_get_contents($file)) : '';
        $cache[$name] = $svg ? str_replace('<svg ', '<svg class="h-[1.1em] w-[1.1em] shrink-0" aria-hidden="true" focusable="false" ', $svg) : '';
    }
    return $cache[$name];
}

// ikon untuk item menu sidebar (kunci: "page|action")
function menu_icon(string $page, string $action): string
{
    $map = [
        'dashboard|index' => 'layout-dashboard', 'mahasiswa|index' => 'graduation-cap', 'konselor|index' => 'users',
        'layanan|index' => 'heart-handshake', 'instrumen|index' => 'clipboard-list', 'janji|index' => 'calendar-check',
        'asesmen|riwayat' => 'chart-bar', 'jadwal|index' => 'calendar-clock', 'sesi|index' => 'messages-square',
        'catatan|index' => 'notebook-pen', 'jadwal_tersedia|index' => 'calendar-days', 'asesmen|index' => 'clipboard-pen',
    ];
    return icon($map["$page|$action"] ?? '');
}

// ikon untuk tombol berdasarkan labelnya; kosong bila tidak dikenal
function label_icon(string $label): string
{
    $map = [
        'Ubah' => 'pencil', 'Hapus' => 'trash-2', 'Detail' => 'eye', 'Lihat Catatan' => 'eye',
        'Isi Asesmen' => 'clipboard-pen', 'Kelola Soal' => 'list-checks', 'Tulis Catatan' => 'notebook-pen',
        'Buat Sesi' => 'messages-square', 'Konfirmasi' => 'check', 'Tolak' => 'x', 'Batalkan' => 'ban',
        'Tandai Selesai' => 'circle-check', 'Kelola Instrumen' => 'clipboard-list', 'Lihat Janji Masuk' => 'calendar-check',
        'Lihat Jadwal Konselor' => 'calendar-days', 'Pesan Jadwal' => 'calendar-plus', 'Kembali' => 'arrow-left', 'Riwayat' => 'history', 'Batal' => 'x',
        'Kirim Jawaban' => 'send', 'Masuk' => 'log-in', 'Daftar' => 'user-plus', 'Keluar' => 'log-out',
        'Kembali ke beranda' => 'house',
    ];
    $name = $map[$label] ?? (str_starts_with($label, 'Tambah') ? 'plus' : '');
    return $name ? icon($name) : '';
}

// ---- CSRF ----
function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
}

// ---- flash message (pesan sekali tampil) ----
function flash(?string $message = null, string $type = 'success'): ?array
{
    if ($message !== null) {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        return null;
    }
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

// opsi select boleh berupa list ['a','b'] atau map ['id' => 'label']; hasilnya selalu map
function option_map(array $options): array
{
    return $options === array_values($options) ? array_combine($options, $options) : $options;
}

// kelas Tailwind untuk tombol: btn('red'), btn('ghost', true) untuk ukuran kecil
function btn(string $color = 'brand', bool $small = false): string
{
    $variants = [
        'brand' => 'bg-brand text-white', 'primary' => 'bg-brand text-white',
        'green' => 'bg-ok text-white', 'amber' => 'bg-warn text-white', 'red' => 'bg-bad text-white',
        'gray' => 'bg-neutral text-white', 'accent' => 'bg-accent text-white',
        'secondary' => 'bg-accent text-brand-dark',
        'ghost' => 'bg-transparent text-brand border border-line-strong hover:bg-paper',
        'topbar' => 'bg-transparent text-paper border border-paper/10 hover:bg-brand',
    ];
    $solid = !in_array($color, ['ghost', 'topbar'], true) ? ' hover:brightness-90' : '';
    $size = $small ? 'px-[.65rem] py-1 text-[.8rem]' : 'px-[.9rem] py-[.4rem] text-sm';
    return "inline-flex items-center gap-[.4rem] rounded font-ui font-medium cursor-pointer $size " . ($variants[$color] ?? $variants['brand']) . $solid;
}

// label status berwarna (kelas Tailwind)
function badge(string $value): string
{
    $colors = [
        'aktif' => 'green', 'tersedia' => 'green', 'selesai' => 'green',
        'dikonfirmasi' => 'blue', 'dijadwalkan' => 'blue', 'berlangsung' => 'blue',
        'menunggu' => 'amber', 'dipesan' => 'purple',
        'ditolak' => 'red', 'dibatalkan' => 'red',
    ];
    $styles = [
        'green' => 'bg-[#e4f5ec] text-[#276749]', 'blue' => 'bg-[#e3effa] text-[#2b6cb0]',
        'amber' => 'bg-[#fdf3de] text-[#975a16]', 'purple' => 'bg-[#ece9f9] text-[#5a4fa0]',
        'red' => 'bg-[#fdeceb] text-[#9b2c2c]', 'gray' => 'bg-[#edf1f2] text-[#4a5a63]',
    ];
    $style = $styles[$colors[$value] ?? 'gray'];
    return '<span class="inline-block rounded px-[.6rem] py-[.15rem] text-xs font-medium ' . $style . '">' . e($value) . '</span>';
}

// menentukan menu sidebar yang aktif berdasarkan halaman dan aksi saat ini
function active_menu(array $menu, string $page, string $action): ?int
{
    $match = fn($item) => $item[1] === $page;
    foreach ($menu as $i => $item) {
        if ($match($item) && $item[2] === $action) return $i;
    }
    foreach ($menu as $i => $item) {
        if ($match($item) && $item[2] === 'index') return $i;
    }
    return null;
}
