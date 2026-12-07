<?php
// Base controller: cek hak akses, CSRF, render view, dan validasi form.
// Method public pada controller turunan = halaman/aksi yang bisa diakses lewat URL.
abstract class Controller
{
    protected array $roles = [];   // hak akses yang boleh masuk; kosong = halaman publik
    protected array $user = [];

    public function __construct()
    {
        $this->user = auth() ?? [];

        if ($this->roles) {
            if (!$this->user) {
                $this->redirect('auth', 'login');
            }
            $this->authorize(...$this->roles);
        }

        if ($this->isPost()) {
            $token = $_POST['_token'] ?? '';
            if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
                $this->abort(419, 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.');
            }
        }
    }

    // ---------- hak akses & request ----------
    protected function authorize(string ...$roles): void
    {
        if (!in_array($this->user['role'] ?? '', $roles, true)) {
            $this->abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    protected function profileId(): string
    {
        return $this->user['profile_id'];
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function requirePost(): void
    {
        if (!$this->isPost()) {
            $this->abort(405, 'Aksi ini harus dikirim lewat tombol/formulir.');
        }
    }

    protected function id(): string
    {
        return is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
    }

    // ---------- respon ----------
    protected function redirect(string $page, string $action = 'index', array $params = []): void
    {
        header('Location: ' . url($page, $action, $params));
        exit;
    }

    protected function abort(int $code, string $message): void
    {
        http_response_code($code);
        $this->render('errors/error', ['title' => "Error $code", 'code' => $code, 'message' => $message]);
        exit;
    }

    protected function render(string $view, array $data = []): void
    {
        // tiap bagian di-include dalam scope sendiri supaya variabel header (mis. $action, $page
        // dari loop menu) tidak menimpa variabel milik view, seperti $action pada form
        $include = static function (string $file, array $vars): void {
            extract($vars);
            include $file;
        };
        $include(BASE_PATH . '/views/includes/header.php', $data);
        $include(BASE_PATH . "/views/$view.php", $data);
        $include(BASE_PATH . '/views/includes/footer.php', $data);
    }

    // halaman penuh yang berdiri sendiri (punya <html> sendiri), mis. views/auth/login.php;
    // tidak memakai header/footer aplikasi
    protected function renderPage(string $view, array $data = []): void
    {
        $include = static function (string $file, array $vars): void {
            extract($vars);
            include $file;
        };
        $include(BASE_PATH . "/views/$view.php", $data);
    }

    // halaman tabel generik (views/includes/tabel.php); $actionsFor menerima satu baris dan mengembalikan daftar tombol (lihat link()/button())
    protected function listPage(string $title, array $rows, array $columns, ?callable $actionsFor = null,
                                array $links = [], ?string $createUrl = null): void
    {
        $actions = $actionsFor ? array_map($actionsFor, $rows) : [];
        $this->render('includes/tabel', compact('title', 'rows', 'columns', 'actions', 'links', 'createUrl'));
    }

    // halaman form generik (views/includes/form.php) yang dibangun dari definisi $fields
    protected function formPage(string $title, array $fields, array $row, array $errors, string $action,
                                ?string $cancelUrl = null, bool $creating = true, string $submit = 'Simpan', array $links = []): void
    {
        $this->render('includes/form', compact('title', 'fields', 'row', 'errors', 'action', 'cancelUrl', 'creating', 'submit', 'links'));
    }

    protected function link(string $label, string $url, string $color = 'brand'): array
    {
        return ['label' => $label, 'url' => $url, 'color' => $color, 'post' => false];
    }

    protected function button(string $label, string $url, string $color = 'red', string $confirm = 'Lanjutkan?'): array
    {
        return ['label' => $label, 'url' => $url, 'color' => $color, 'post' => true, 'confirm' => $confirm];
    }

    // ---------- form: ambil input & validasi ----------
    /*
     * Definisi field: nama => [
     *   'label' => ..., 'type' => text|email|password|number|date|time|textarea|select,
     *   'options' => list atau map (untuk select), 'required' => true|false,
     *   'max' / 'min' => batas panjang (teks) atau nilai (number), 'hint' => teks bantuan ]
     */
    protected function collect(array $fields): array
    {
        $data = [];
        foreach ($fields as $name => $field) {
            $value = $_POST[$name] ?? '';
            $value = is_string($value) ? $value : '';
            $data[$name] = ($field['type'] ?? 'text') === 'password' ? $value : trim($value);
        }
        return $data;
    }

    protected function validate(array $fields, array $data, bool $creating = true): array
    {
        $errors = [];
        foreach ($fields as $name => $field) {
            $type = $field['type'] ?? 'text';
            $label = $field['label'];
            $value = $data[$name];
            // password boleh kosong saat edit (artinya tidak diganti)
            $required = ($field['required'] ?? true) && !($type === 'password' && !$creating);

            if ($value === '') {
                if ($required) $errors[] = "$label wajib diisi.";
                continue;
            }

            $problem = match (true) {
                $type === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL) => "$label tidak valid.",
                $type === 'password' && strlen($value) < 6 => "$label minimal 6 karakter.",
                $type === 'select' && !isset(option_map($field['options'])[$value]) => "$label tidak valid.",
                $type === 'number' && !is_numeric($value) => "$label harus berupa angka.",
                $type === 'number' && isset($field['min']) && $value < $field['min'] => "$label minimal {$field['min']}.",
                $type === 'number' && isset($field['max']) && $value > $field['max'] => "$label maksimal {$field['max']}.",
                $type !== 'number' && isset($field['max']) && mb_strlen($value) > $field['max'] => "$label maksimal {$field['max']} karakter.",
                default => null,
            };
            if ($problem) $errors[] = $problem;
        }
        return $errors;
    }

    // pesan ramah untuk error database yang wajar terjadi; error lain dilempar ulang (jadi halaman 500)
    protected function dbMessage(PDOException $e): string
    {
        return match ($e->errorInfo[1] ?? 0) {
            1062 => 'Data duplikat: username, email, atau nilai unik lain sudah dipakai.',
            1451 => 'Data tidak dapat dihapus karena masih dipakai oleh data lain.',
            1452 => 'Data terkait tidak ditemukan.',
            default => throw $e,
        };
    }
}
