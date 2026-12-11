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
            $this->dbname   = isset($parts['path']) ? ltrim($parts['path'], '/') : 'railway';
            $this->username = $parts['user'] ?? 'postgres';
            $this->password = $parts['pass'] ?? '';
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

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];

            // Aktifkan SSL otomatis saat berjalan di cloud (bukan localhost)
            if ($this->host !== 'localhost' && $this->host !== '127.0.0.1') {
                $options[PDO::PGSQL_ATTR_SSL_MODE] = PDO::SSLMODE_REQUIRE;
            }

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