<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

class Database {

    private static ?PDO $connection = null;

    public static function connect(): PDO {

        if (self::$connection === null) {

            $dsn = 'pgsql:host=' . POSTGRES_HOST .
                   ';port=' . POSTGRES_PORT .
                   ';dbname=' . POSTGRES_DB;

            self::$connection = new PDO(
                $dsn,
                POSTGRES_USER,
                POSTGRES_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }

        return self::$connection;
    }

    public static function driver(): string {
        return 'postgres';
    }
}