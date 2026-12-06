<?php
    // Front controller: semua request masuk lewat sini.
    // Format URL: index.php?page=<halaman>&action=<aksi>&id=<id>
    define('BASE_PATH', __DIR__);

    require_once BASE_PATH . '/config/database.php';
    require_once BASE_PATH . '/config/helpers.php';

    // memuat class otomatis dari folder models/ dan controllers/
    spl_autoload_register(function ($class) {
        foreach (['models', 'controllers'] as $dir) {
            $file = BASE_PATH . "/$dir/$class.php";
            if (is_file($file)) {
                require_once $file;
                return;
            }
        }
    });

    // daftar halaman yang boleh diakses: page => controller
    $routes = [
        // autentikasi terpisah per hak akses
        'beranda' => HomeController::class,          // beranda tamu
        'auth' => AuthController::class,          // mahasiswa: masuk + daftar
        'auth_konselor' => KonselorAuthController::class,  // konselor: masuk saja
        'auth_admin' => AdminAuthController::class,     // admin: masuk saja
        'dashboard' => DashboardController::class,
        // admin
        'mahasiswa' => MahasiswaController::class,
        'konselor' => KonselorController::class,
        'layanan'  => LayananController::class,
        'instrumen' => InstrumenController::class,
        'soal' => SoalController::class,
        // konselor
        'jadwal'    => JadwalController::class,
        // mahasiswa
        'jadwal_tersedia' => JadwalTersediaController::class,
        'sesi'      => SesiController::class,
        'catatan'   => CatatanController::class,
        // bersama
        'janji'     => JanjiController::class,
        'asesmen'   => AsesmenController::class,
    ];

    $page   = is_string($_GET['page'] ?? null) ? $_GET['page'] : (auth() ? 'dashboard' : 'beranda');
    $action = is_string($_GET['action'] ?? null) ? $_GET['action'] : (str_starts_with($page, 'auth') ? 'login' : 'index');

    try {
        $controller = isset($routes[$page]) ? new $routes[$page]() : null;

        // hanya method public (bukan __construct dll.) yang dianggap sebagai aksi
        if ($controller && $action !== '' && $action[0] !== '_' && is_callable([$controller, $action])) {
            $controller->$action();
        } else {
            (new ErrorController())->notFound();
        }
    } catch (Throwable $e) {
        error_log($e);
        (new ErrorController())->serverError();
    }
?>
