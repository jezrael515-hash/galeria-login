<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

class Database {
    private static ?PDO $connection = null;

    public static function connect(): PDO {
        if (self::$connection === null) {
            $dsn = 'mysql:host=' . MARIADB_HOST .
                   ';dbname=' . MARIADB_DB .
                   ';charset=' . MARIADB_CHARSET;

            self::$connection = new PDO($dsn, MARIADB_USER, MARIADB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
        }
        return self::$connection;
    }

    public static function driver(): string {
        return 'mariadb';
    }
}
