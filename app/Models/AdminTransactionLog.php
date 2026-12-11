
<?php
require_once __DIR__ . '/../../core/Database.php';

class AdminTransactionLog
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    public function getAll()
    {
        $query = "SELECT
                    l.id,
                    l.transaction_id,
                    t.invoice_code,
                    u.name AS customer_name,
                    l.admin_id,
                    l.old_status,
                    l.new_status,
                    l.notes,
                    l.created_at
                  FROM transaction_status_logs l
                  LEFT JOIN transactions t
                    ON l.transaction_id = t.id
                  LEFT JOIN users u
                    ON t.user_id = u.id
                  ORDER BY l.created_at DESC";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByTransactionId($transactionId)
    {
        $query = "SELECT *
                  FROM transaction_status_logs
                  WHERE transaction_id = :transaction_id
                  ORDER BY created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':transaction_id' => $transactionId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
