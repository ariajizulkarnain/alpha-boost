
<?php

require_once __DIR__ . '/../../core/Database.php';

class AdminTransaction
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // Mengambil semua transaksi pelanggan
    public function getAll()
    {
        $query = "SELECT
                    t.id,
                    t.invoice_code,
                    u.name AS customer_name,
                    t.game_user_id,
                    t.game_zone_id,
                    t.total_amount,
                    t.status,
                    t.created_at
                  FROM transactions t
                  JOIN users u ON u.id = t.user_id
                  ORDER BY t.created_at DESC";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil detail satu transaksi
    public function getById($id)
    {
        $query = "SELECT
                    t.*,
                    u.name AS customer_name,
                    u.email AS customer_email
                  FROM transactions t
                  JOIN users u ON u.id = t.user_id
                  WHERE t.id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Menyelesaikan pesanan yang sedang diproses
    public function completeOrder($transactionId, $adminId)
    {
        try {
            $this->db->beginTransaction();

            // Mengunci transaksi agar tidak diproses bersamaan
            $query = "SELECT
                        id,
                        user_id,
                        invoice_code,
                        status
                      FROM transactions
                      WHERE id = :id
                      FOR UPDATE";

            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':id' => $transactionId
            ]);

            $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$transaction) {
                throw new Exception('Transaksi tidak ditemukan.');
            }

            // Memastikan status masih Diproses
            if ($transaction['status'] !== 'Diproses') {
                throw new Exception(
                    'Hanya transaksi berstatus Diproses yang dapat diselesaikan.'
                );
            }

            // Mengubah status transaksi menjadi Berhasil
            $query = "UPDATE transactions
                      SET status = 'Berhasil'
                      WHERE id = :id";

            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':id' => $transactionId
            ]);

            // Mencatat riwayat perubahan status
            $query = "INSERT INTO transaction_status_logs
                      (
                          transaction_id,
                          admin_id,
                          old_status,
                          new_status,
                          notes
                      )
                      VALUES
                      (
                          :transaction_id,
                          :admin_id,
                          :old_status,
                          :new_status,
                          :notes
                      )";

            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':transaction_id' => $transactionId,
                ':admin_id' => $adminId,
                ':old_status' => 'Diproses',
                ':new_status' => 'Berhasil',
                ':notes' => 'Pesanan selesai dan Diamond berhasil dikirim.'
            ]);

            // Mengirim notifikasi kepada pelanggan
            $query = "INSERT INTO notifications
                      (
                          user_id,
                          admin_id,
                          title,
                          message,
                          is_read
                      )
                      VALUES
                      (
                          :user_id,
                          NULL,
                          :title,
                          :message,
                          FALSE
                      )";

            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':user_id' => $transaction['user_id'],
                ':title' => 'Pesanan Berhasil',
                ':message' =>
                    'Transaksi ' . $transaction['invoice_code'] .
                    ' telah selesai. Diamond berhasil dikirim.'
            ]);

            $this->db->commit();

            return true;

        } catch (Exception $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}
