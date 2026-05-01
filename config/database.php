<?php

class Database {
    private static $conn;

    private static function env($key, $default = null) {
        $value = getenv($key);

        if ($value === false || $value === '') {
            return $default;
        }

        return $value;
    }

    private static function config() {
        return [
            'host' => self::env('DB_HOST', '127.0.0.1'),
            'port' => self::env('DB_PORT', '3306'),
            'db_name' => self::env('DB_NAME', ''),
            'username' => self::env('DB_USER', ''),
            'password' => self::env('DB_PASS', ''),
        ];
    }

    public static function connect() {
        if (self::$conn === null) {
            $config = self::config();

            try {
                self::$conn = new PDO(
                    "mysql:host={$config['host']};port={$config['port']};dbname={$config['db_name']};charset=utf8mb4",
                    $config['username'],
                    $config['password']
                );
                self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                error_log('Database connection failed.');
                echo 'Connection Error.';
                exit;
            }
        }

        return self::$conn;
    }

    public static function getConfig() {
        $config = self::config();

        return [
            'host' => $config['host'],
            'port' => $config['port'],
            'db_name' => $config['db_name'],
            'username' => $config['username'],
        ];
    }
}
