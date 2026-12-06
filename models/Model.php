<?php
// Base model: CRUD generik untuk satu tabel.
// Model turunan cukup mengisi $table, $pk, $prefix, $fillable (dan baseSql() bila perlu JOIN).
// Tabel utama selalu memakai alias "t" agar kondisi WHERE konsisten, mis. ['t.id_mahasiswa' => $id].
abstract class Model
{
    protected static string $table;
    protected static string $pk;
    protected static string $prefix;
    protected static array $fillable = [];
    protected static string $orderBy = '';

    // ---------- helper query ----------
    protected static function run(string $sql, array $params = []): PDOStatement
    {
        global $pdo;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // menambahkan kondisi WHERE (semua dengan operator "=") ke SQL dasar, lalu mengambil semua baris
    protected static function select(string $sql, array $where = [], string $tail = ''): array
    {
        $parts = [];
        $params = [];
        foreach ($where as $column => $value) {
            $placeholder = str_replace('.', '_', $column);
            $parts[] = "$column = :$placeholder";
            $params[$placeholder] = $value;
        }
        $glue = str_contains($sql, ' WHERE ') ? ' AND ' : ' WHERE ';
        $clause = $parts ? $glue . implode(' AND ', $parts) : '';
        return static::run($sql . $clause . $tail, $params)->fetchAll();
    }

    protected static function transaction(callable $work)
    {
        global $pdo;
        $pdo->beginTransaction();
        try {
            $result = $work();
            $pdo->commit();
            return $result;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    protected static function baseSql(): string
    {
        return 'SELECT t.* FROM `' . static::$table . '` t';
    }

    public static function pkName(): string
    {
        return static::$pk;
    }

    // ---------- baca ----------
    public static function all(array $where = []): array
    {
        $order = static::$orderBy ? ' ORDER BY ' . static::$orderBy : '';
        return static::select(static::baseSql(), $where, $order);
    }

    public static function find(string $id, array $where = []): ?array
    {
        return static::all(['t.' . static::$pk => $id] + $where)[0] ?? null;
    }

    public static function count(array $where = []): int
    {
        return count(static::all($where));
    }

    // ---------- tulis ----------
    public static function newId(): string
    {
        return static::$prefix . strtoupper(bin2hex(random_bytes(5)));
    }

    public static function create(array $data): string
    {
        $data = array_intersect_key($data, array_flip(static::$fillable));
        $data[static::$pk] = static::newId();
        $columns = array_keys($data);

        $sql = sprintf(
            'INSERT INTO `%s` (%s) VALUES (%s)',
            static::$table,
            implode(', ', array_map(fn($c) => "`$c`", $columns)),
            implode(', ', array_map(fn($c) => ":$c", $columns))
        );
        static::run($sql, $data);
        return $data[static::$pk];
    }

    public static function update(string $id, array $data): void
    {
        $data = array_intersect_key($data, array_flip(static::$fillable));
        if (!$data) return;

        $sets = implode(', ', array_map(fn($c) => "`$c` = :$c", array_keys($data)));
        $sql = sprintf('UPDATE `%s` SET %s WHERE `%s` = :__id', static::$table, $sets, static::$pk);
        static::run($sql, $data + ['__id' => $id]);
    }

    public static function delete(string $id): void
    {
        static::deleteWhere([static::$pk => $id]);
    }

    public static function deleteWhere(array $where): void
    {
        $conditions = implode(' AND ', array_map(fn($c) => "`$c` = :$c", array_keys($where)));
        static::run(sprintf('DELETE FROM `%s` WHERE %s', static::$table, $conditions), $where);
    }
}
