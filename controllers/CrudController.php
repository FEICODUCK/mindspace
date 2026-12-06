<?php
// CRUD generik: daftar, tambah, ubah, hapus.
// Controller turunan cukup mengisi $model, $page, $label, $fields, $columns,
// lalu (opsional) menimpa "hook" di bawah untuk perilaku khusus.
abstract class CrudController extends Controller
{
    protected string $model;
    protected string $page;
    protected string $label;
    protected array $fields = [];
    protected array $columns = [];
    protected array $carry = [];   // parameter GET yang dibawa di semua URL (mis. 'instrumen')
    protected bool $canCreate = true; // false = tidak ada tombol Tambah (data dibuat dari halaman lain)

    // ---------- hook yang boleh ditimpa ----------
    protected function fixed(): array { return []; }                 // nilai tetap saat menyimpan data baru
    protected function filter(): array { return $this->fixed(); }    // batas data yang boleh dilihat/diubah
    protected function defaults(): array { return []; }              // isi awal form tambah
    protected function guard(array $row): ?string { return null; }   // pesan error bila data tidak boleh diubah/dihapus
    protected function check(array $data): array { return []; }      // validasi tambahan (antar-field)
    protected function title(): string { return $this->label; }
    protected function headerLinks(): array { return []; }           // tautan di atas tabel [label => url]
    protected function extraActions(array $row): array { return []; } // tombol tambahan per baris

    // ---------- aksi (bisa diakses lewat URL) ----------
    public function index(): void
    {
        $this->listPage(
            $this->title(),
            $this->model::all($this->filter()),
            $this->columns,
            fn($row) => array_merge($this->extraActions($row), $this->crudActions($row)),
            links: $this->headerLinks(),
            createUrl: $this->canCreate ? $this->route('create') : null
        );
    }

    public function create(): void
    {
        $this->showForm($this->defaults(), true);
    }

    public function store(): void
    {
        $this->requirePost();
        $this->save(null);
    }

    public function edit(): void
    {
        $row = $this->loadRow();
        $this->ensureEditable($row);
        $this->showForm($row, false);
    }

    public function update(): void
    {
        $this->requirePost();
        $row = $this->loadRow();
        $this->ensureEditable($row);
        $this->save($row);
    }

    public function delete(): void
    {
        $this->requirePost();
        $row = $this->loadRow();
        $this->ensureEditable($row);
        try {
            $this->model::delete($this->id());
            flash($this->label . ' berhasil dihapus.');
        } catch (PDOException $e) {
            flash($this->dbMessage($e), 'error');
        }
        $this->back();
    }

    // ---------- internal ----------
    protected function route(string $action, array $params = []): string
    {
        return url($this->page, $action, $params + array_intersect_key($_GET, array_flip($this->carry)));
    }

    protected function back(): void
    {
        header('Location: ' . $this->route('index'));
        exit;
    }

    protected function loadRow(): array
    {
        return $this->model::find($this->id(), $this->filter())
            ?? $this->abort(404, $this->label . ' tidak ditemukan.');
    }

    private function ensureEditable(array $row): void
    {
        if ($message = $this->guard($row)) {
            flash($message, 'error');
            $this->back();
        }
    }

    private function crudActions(array $row): array
    {
        $id = ['id' => $row[$this->model::pkName()] ?? ''];
        return [
            $this->link('Ubah', $this->route('edit', $id), 'amber'),
            $this->button('Hapus', $this->route('delete', $id), 'red', 'Hapus ' . strtolower($this->label) . ' ini?'),
        ];
    }

    // field ber-'edit_only' (mis. status akun) tidak ada di form tambah; nilainya diisi dari 'default'
    private function formFields(bool $creating): array
    {
        return $creating ? array_filter($this->fields, fn($f) => empty($f['edit_only'])) : $this->fields;
    }

    private function editOnlyDefaults(): array
    {
        $defaults = [];
        foreach ($this->fields as $name => $field) {
            if (!empty($field['edit_only'])) $defaults[$name] = $field['default'] ?? '';
        }
        return $defaults;
    }

    private function save(?array $row): void
    {
        $creating = $row === null;
        $fields = $this->formFields($creating);
        $data = $this->collect($fields);
        $errors = array_merge($this->validate($fields, $data, $creating), $this->check($data));

        if (!$errors) {
            try {
                $creating
                    ? $this->model::create($data + $this->editOnlyDefaults() + $this->fixed())
                    : $this->model::update($this->id(), $data);
                flash($this->label . ' berhasil ' . ($creating ? 'ditambahkan.' : 'diperbarui.'));
                $this->back();
            } catch (PDOException $e) {
                $errors[] = $this->dbMessage($e);
            }
        }
        $this->showForm($data + ($row ?? []), $creating, $errors);
    }

    private function showForm(array $row, bool $creating, array $errors = []): void
    {
        $this->formPage(
            title: ($creating ? 'Tambah ' : 'Ubah ') . $this->label,
            fields: $this->formFields($creating),
            row: $row,
            errors: $errors,
            action: $creating ? $this->route('store') : $this->route('update', ['id' => $this->id()]),
            cancelUrl: $this->route('index'),
            creating: $creating
        );
    }
}
