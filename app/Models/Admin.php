
<?php

require_once __DIR__ . '/../../core/Database.php';

class Admin
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // Memeriksa login Admin
    public function login($email, $password)
    {
        $query = "SELECT id, name, email, password
                  FROM admins
                  WHERE email = :email";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':email' => $email]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$admin) {
            return false;
        }

        // Mendukung password hash dan password lama
        $validPassword = password_verify($password, $admin['password']);

        if (!$validPassword && hash_equals((string) $admin['password'], (string) $password)) {
            // Migrasi password lama menjadi hash
            $newHash = password_hash($password, PASSWORD_DEFAULT);

            $update = $this->db->prepare(
                "UPDATE admins SET password = :password WHERE id = :id"
            );

            $update->execute([
                ':password' => $newHash,
                ':id' => $admin['id']
            ]);

            $validPassword = true;
        }

        if (!$validPassword) {
            return false;
        }

        unset($admin['password']);

        return $admin;
    }

    // Mengambil profil admin
    public function getById($id)
    {
        $query = "SELECT id, name, email
                  FROM admins
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mengubah nama dan email admin
    public function updateProfile($id, $name, $email)
    {
        $query = "UPDATE admins
                  SET name = :name,
                      email = :email
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':id' => $id
        ]);
    }

    // Mengganti password admin
    public function changePassword($id, $oldPassword, $newPassword)
    {
        $query = "SELECT password
                  FROM admins
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);

        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$admin) {
            return false;
        }

        $currentPassword = $admin['password'];

        $validPassword = password_verify($oldPassword, $currentPassword);

        // Mendukung password lama sebelum migrasi
        if (!$validPassword) {
            $validPassword = hash_equals(
                (string) $currentPassword,
                (string) $oldPassword
            );
        }

        if (!$validPassword) {
            return false;
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

        $update = $this->db->prepare(
            "UPDATE admins SET password = :password WHERE id = :id"
        );

        return $update->execute([
            ':password' => $newHash,
            ':id' => $id
        ]);
    }
}
