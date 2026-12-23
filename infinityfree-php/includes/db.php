<?php
/**
 * Core PHP PDO MySQL Connection & Prepared Statement Helpers
 */

declare(strict_types=1);

if (!defined('JISA_ROOT')) {
    define('JISA_ROOT', dirname(__DIR__));
}

function app_config(?string $key = null, mixed $default = null): mixed
{
    static $cfg = null;
    if ($cfg === null) {
        $exampleFile = JISA_ROOT . '/config/config.example.php';
        $cfg = is_file($exampleFile) ? (array) (require $exampleFile) : [];

        $configFile = JISA_ROOT . '/config/config.php';
        if (is_file($configFile)) {
            $loaded = (array) (require $configFile);
            $cfg = array_replace_recursive($cfg, $loaded);
        }

        // Also support config/database.php (copied from config/database.example.php)
        $dbConfigFile = JISA_ROOT . '/config/database.php';
        if (is_file($dbConfigFile)) {
            $dbLoaded = (array) (require $dbConfigFile);
            if (isset($dbLoaded['db']) || isset($dbLoaded['app'])) {
                $cfg = array_replace_recursive($cfg, $dbLoaded);
            } elseif (isset($dbLoaded['host']) || isset($dbLoaded['name']) || isset($dbLoaded['database'])) {
                $cfg['db'] = array_merge($cfg['db'] ?? [], [
                    'host'    => $dbLoaded['host'] ?? ($cfg['db']['host'] ?? '127.0.0.1'),
                    'port'    => (int) ($dbLoaded['port'] ?? ($cfg['db']['port'] ?? 3306)),
                    'name'    => $dbLoaded['name'] ?? ($dbLoaded['database'] ?? ($cfg['db']['name'] ?? 'jisa_decor')),
                    'user'    => $dbLoaded['user'] ?? ($dbLoaded['username'] ?? ($cfg['db']['user'] ?? 'root')),
                    'pass'    => $dbLoaded['pass'] ?? ($dbLoaded['password'] ?? ($cfg['db']['pass'] ?? '')),
                    'charset' => $dbLoaded['charset'] ?? ($cfg['db']['charset'] ?? 'utf8mb4'),
                ]);
                if (array_key_exists('base_url', $dbLoaded)) {
                    $cfg['app']['base_url'] = (string) $dbLoaded['base_url'];
                }
            }
        }
    }
    if ($key === null) {
        return $cfg;
    }
    $parts = explode('.', $key);
    $val = $cfg;
    foreach ($parts as $p) {
        if (!is_array($val) || !array_key_exists($p, $val)) {
            return $default;
        }
        $val = $val[$p];
    }
    return $val;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $db = app_config('db', []);
    $host = (string) ($db['host'] ?? '127.0.0.1');
    $port = (int) ($db['port'] ?? 3306);
    $name = (string) ($db['name'] ?? 'jisa_decor');
    $user = (string) ($db['user'] ?? 'root');
    $pass = (string) ($db['pass'] ?? '');
    $charset = (string) ($db['charset'] ?? 'utf8mb4');

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $name, $charset);
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        $pdo->exec("SET NAMES {$charset} COLLATE utf8mb4_unicode_ci");
        $pdo->exec("SET time_zone = '+05:30'");
    } catch (PDOException $e) {
        if (app_config('app.debug', false)) {
            throw $e;
        }
        http_response_code(500);
        exit('Database connection error. Please check config/config.php settings.');
    }

    return $pdo;
}

function db_all(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function db_one(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row !== false ? $row : null;
}

function db_val(string $sql, array $params = [], mixed $default = null): mixed
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $val = $stmt->fetchColumn();
    return $val !== false ? $val : $default;
}

function db_exec(string $sql, array $params = []): int
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

function db_insert(string $sql, array $params = []): int
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) db()->lastInsertId();
}

function db_table_exists(string $table): bool
{
    static $cache = [];
    if (array_key_exists($table, $cache)) {
        return $cache[$table];
    }
    try {
        $stmt = db()->prepare(
            'SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?'
        );
        $stmt->execute([$table]);
        $cache[$table] = ((int) $stmt->fetchColumn()) > 0;
    } catch (Throwable $e) {
        $cache[$table] = false;
    }
    return $cache[$table];
}

function db_now(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d H:i:s');
}
