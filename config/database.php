<?php
/**
 * ELVARA — PDO connection (singleton) + tiny query helpers. All queries use prepared statements.
 */
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $host = (string)env('DB_HOST', '127.0.0.1');
    $port = (string)env('DB_PORT', '3306');
    $name = (string)env('DB_NAME', 'elvara');
    $user = (string)env('DB_USER', 'root');
    $pass = (string)env('DB_PASS', '');
    $charset = (string)env('DB_CHARSET', 'utf8mb4');

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";
    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE utf8mb4_unicode_ci",
        ]);
        // Keep stored timestamps in the app timezone offset for display consistency
        $offset = (new DateTime('now', new DateTimeZone(APP_TIMEZONE)))->format('P');
        $pdo->exec("SET time_zone = '{$offset}'");
    } catch (PDOException $e) {
        http_response_code(500);
        error_log('[Elvara] DB connection failed: ' . $e->getMessage());
        if (APP_DEBUG) {
            exit('<pre>Database connection failed: ' . htmlspecialchars($e->getMessage()) . "\n\nCheck your .env file and import database/elvara.sql.</pre>");
        }
        exit('Layanan sedang tidak tersedia. Silakan coba beberapa saat lagi.');
    }
    return $pdo;
}

function db_all(string $sql, array $params = []): array
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

function db_one(string $sql, array $params = []): ?array
{
    $st = db()->prepare($sql);
    $st->execute($params);
    $row = $st->fetch();
    return $row === false ? null : $row;
}

function db_val(string $sql, array $params = [])
{
    $st = db()->prepare($sql);
    $st->execute($params);
    $v = $st->fetchColumn();
    return $v === false ? null : $v;
}

function db_exec(string $sql, array $params = []): int
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->rowCount();
}

function db_insert(string $table, array $data): int
{
    $cols = array_keys($data);
    $sql = 'INSERT INTO `' . $table . '` (`' . implode('`,`', $cols) . '`) VALUES (' . implode(',', array_map(fn($c) => ':' . $c, $cols)) . ')';
    db()->prepare($sql)->execute($data);
    return (int)db()->lastInsertId();
}

function db_update(string $table, array $data, string $where, array $whereParams = []): int
{
    $set = implode(',', array_map(fn($c) => "`{$c}`=:{$c}", array_keys($data)));
    $st = db()->prepare("UPDATE `{$table}` SET {$set} WHERE {$where}");
    $st->execute($data + $whereParams);
    return $st->rowCount();
}
