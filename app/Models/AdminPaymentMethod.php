
<?php

require_once __DIR__ . '/../../core/Database.php';

class AdminPaymentMethod
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    public function getAll()
    {
        $query = "SELECT * FROM payment_methods ORDER BY id DESC";
        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM payment_methods WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $query = "INSERT INTO payment_methods
                  (method_name, method_type, account_name,
                   account_number, qr_image, is_active)
                  VALUES
                  (:method_name, :method_type, :account_name,
                   :account_number, :qr_image, CAST(:is_active AS BOOLEAN))";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':method_name' => $data['method_name'],
            ':method_type' => $data['method_type'],
            ':account_name' => $data['account_name'],
            ':account_number' => $data['account_number'],
            ':qr_image' => $data['qr_image'],
            ':is_active' => $data['is_active'] ? 'true' : 'false'
        ]);
    }

    public function update($id, $data)
    {
        $query = "UPDATE payment_methods SET
                  method_name = :method_name,
                  method_type = :method_type,
                  account_name = :account_name,
                  account_number = :account_number,
                  qr_image = :qr_image,
                  is_active = CAST(:is_active AS BOOLEAN)
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':method_name' => $data['method_name'],
            ':method_type' => $data['method_type'],
            ':account_name' => $data['account_name'],
            ':account_number' => $data['account_number'],
            ':qr_image' => $data['qr_image'],
            ':is_active' => $data['is_active'] ? 'true' : 'false',
            ':id' => $id
        ]);
    }

    public function setActive($id, $status)
    {
        $query = "UPDATE payment_methods
                  SET is_active = CAST(:status AS BOOLEAN)
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':status' => $status ? 'true' : 'false',
            ':id' => $id
        ]);
    }
}

