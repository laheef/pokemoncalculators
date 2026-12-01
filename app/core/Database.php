<?php
/**
 * Database Connection & Query Helper (PDO Singleton)
 * Pokemon Calculator Hub
 */

namespace App\Core;

use PDO;
use PDOException;

class Database {
    private static ?PDO $instance = null;
    private static string $driver = 'mysql';

    /**
     * Get or create PDO connection
     */
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $sqlitePath = defined('DATA_DIR') ? DATA_DIR . '/database.sqlite' : dirname(__DIR__, 2) . '/data/database.sqlite';
            $preferSqlite = (getenv('DB_DRIVER') === 'sqlite') || file_exists($sqlitePath);

            if (!$preferSqlite) {
                try {
                    $dsn = sprintf(
                        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                        DB_HOST,
                        DB_PORT,
                        DB_NAME,
                        DB_CHARSET
                    );

                    $options = [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
                    ];

                    self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
                    self::$driver = 'mysql';
                    return self::$instance;
                } catch (PDOException $e) {
                    if (!file_exists($sqlitePath)) {
                        if (defined('APP_DEBUG') && APP_DEBUG) {
                            die('Database connection error: ' . $e->getMessage());
                        } else {
                            die('Database connection could not be established. Please check settings.');
                        }
                    }
                }
            }

            try {
                self::$instance = new PDO('sqlite:' . $sqlitePath, null, null, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
                self::$driver = 'sqlite';
                if (method_exists(self::$instance, 'sqliteCreateFunction')) {
                    self::$instance->sqliteCreateFunction('NOW', fn() => date('Y-m-d H:i:s'));
                }
            } catch (PDOException $e) {
                if (defined('APP_DEBUG') && APP_DEBUG) {
                    die('Database connection error: ' . $e->getMessage());
                } else {
                    die('Database connection could not be established. Please check settings.');
                }
            }
        }

        return self::$instance;
    }

    /**
     * Normalize MySQL-specific syntax when running on SQLite
     */
    private static function normalizeSql(string $sql): string {
        self::getInstance();
        if (self::$driver !== 'sqlite') {
            return $sql;
        }
        $sql = preg_replace('/\bINSERT\s+IGNORE\s+INTO\b/i', 'INSERT OR IGNORE INTO', $sql);
        $sql = preg_replace('/\bTRUNCATE\s+TABLE\s+`?(\w+)`?/i', 'DELETE FROM `$1`', $sql);
        $sql = preg_replace('/\bNOW\(\)/i', "datetime('now')", $sql);
        if (stripos($sql, 'ON DUPLICATE KEY UPDATE') !== false) {
            if (stripos($sql, 'INTO settings') !== false || stripos($sql, 'INTO `settings`') !== false) {
                $sql = preg_replace(
                    '/ON\s+DUPLICATE\s+KEY\s+UPDATE.*$/is',
                    "ON CONFLICT(setting_key) DO UPDATE SET setting_value = excluded.setting_value, setting_group = excluded.setting_group, updated_at = datetime('now')",
                    $sql
                );
            } elseif (stripos($sql, 'INTO pages') !== false || stripos($sql, 'INTO `pages`') !== false) {
                $sql = preg_replace(
                    '/ON\s+DUPLICATE\s+KEY\s+UPDATE.*$/is',
                    "ON CONFLICT(slug) DO UPDATE SET title = excluded.title, content = excluded.content, excerpt = excluded.excerpt, page_width_template = excluded.page_width_template, custom_width = excluded.custom_width, is_active = excluded.is_active, meta_title = excluded.meta_title, meta_desc = excluded.meta_desc, updated_at = datetime('now')",
                    $sql
                );
            }
        }
        return $sql;
    }

    /**
     * Run a parameterized query and return all results
     */
    public static function fetchAll(string $sql, array $params = []): array {
        $stmt = self::getInstance()->prepare(self::normalizeSql($sql));
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Run a parameterized query and return single row
     */
    public static function fetchOne(string $sql, array $params = []): ?array {
        $stmt = self::getInstance()->prepare(self::normalizeSql($sql));
        $stmt->execute($params);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    /**
     * Run a parameterized query and return single scalar value
     */
    public static function fetchColumn(string $sql, array $params = [], int $column = 0) {
        $stmt = self::getInstance()->prepare(self::normalizeSql($sql));
        $stmt->execute($params);
        return $stmt->fetchColumn($column);
    }

    /**
     * Execute an INSERT, UPDATE, or DELETE query
     */
    public static function execute(string $sql, array $params = []): bool {
        $stmt = self::getInstance()->prepare(self::normalizeSql($sql));
        return $stmt->execute($params);
    }

    /**
     * Get last insert ID
     */
    public static function lastInsertId(): string {
        return self::getInstance()->lastInsertId();
    }

    /**
     * Get active database driver ('sqlite' or 'mysql')
     */
    public static function getDriver(): string {
        self::getInstance();
        return self::$driver;
    }
}
