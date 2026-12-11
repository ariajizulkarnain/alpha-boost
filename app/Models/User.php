<?php

require_once __DIR__ . '/../../core/Database.php';

class User
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // Fungsi Register
    public function register($name, $email, $phone, $password)
    {
        $query = "INSERT INTO users
                  (name, email, phone, password)
                  VALUES
                  (:name, :email, :phone, :password)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':password' => $password
        ]);
    }

    // Fungsi Login
    public function login($email, $password)
    {
        $query = "SELECT * FROM users
                  WHERE email = :email
                  AND password = :password";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':email' => $email,
            ':password' => $password
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
