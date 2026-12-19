<?php

namespace DataAccess\Database;

use PDO;
use RuntimeException;

class DatabaseConnection{
    public static function getConnection():PDO{
        $host = "127.0.0.1";
        $database = "raportimi_m1";
        $username = "m1_app";
        $password = getenv("M1_DB_PASSWORD");

        if($password === false){
            throw new RuntimeException(
                "Database password is not configured."
            );       }

            $dsn = "mysql:host=$host;port=3306;dbname=$database;charset=utf8mb4";

        return new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }
}