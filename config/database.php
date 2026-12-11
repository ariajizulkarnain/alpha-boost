<?php

class Database
{
    private $host;
    private $port;
    private $dbname;
    private $username;
    private $password;

    public $connection;

    public function __construct()
    {
        $databaseUrl = getenv('DATABASE_URL') ?: ($_ENV['DATABASE_URL'] ?? null);

        if ($databaseUrl) {
            $parts = parse_url($databaseUrl);
            $this->host     = $parts['host'] ?? 'localhost';
            $this->port     = $parts['port'] ?? '5432';
            $this->dbname   = isset($parts['path']) ? urldecode(ltrim($parts['path'], '/')) : 'railway';
            $this->username = isset($parts['user']) ? urldecode($parts['user']) : 'postgres';
            $this->password = isset($parts['pass']) ? urldecode($parts['pass']) : '';
        } else {
            $this->host     = getenv('PGHOST') ?: 'localhost';
            $this->port     = getenv('PGPORT') ?: '5432';
            $this->dbname   = getenv('PGDATABASE') ?: 'alpha_boost_db';
            $this->username = getenv('PGUSER') ?: 'postgres';
            $this->password = getenv('PGPASSWORD') ?: '';
        }
    }

    public function connect()
    {
        $this->connection = null;

        try {
            $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->dbname}";

            // Aktifkan SSL otomatis lewat DSN saat berjalan di cloud (bukan localhost)
            if ($this->host !== 'localhost' && $this->host !== '127.0.0.1') {
                $dsn .= ";sslmode=require";
            }

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];

            $this->connection = new PDO(
                $dsn,
                $this->username,
                $this->password,
                $options
            );

            return $this->connection;
        } catch (PDOException $e) {
            error_log("Database connection error: " . $e->getMessage());
            die("Koneksi database gagal.");
        }
    }
}