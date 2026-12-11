<?php

require_once __DIR__ . '/../config/database.php';

class DatabaseConnection
{
    private static $instance = null;

    public static function getConnection()
    {
        if (self::$instance === null) {
            $database = new Database();
            self::$instance = $database->connect();
        }

        return self::$instance;
    }
}
