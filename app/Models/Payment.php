
<?php

require_once __DIR__ . '/../../core/Database.php';

class Payment
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // Mengambil detail transaksi dan pembayaran terakhir pelanggan
    public function getTransaction($transactionId, $userId)
    {
        $query = "SELECT
                    t.id,
                    t.invoice_code,
                    t.game_user_id,
                    t.game_zone_id,
                    t.total_amount,
                    t.status,
                    t.created_at,
                    td.product_name,
                    td.diamond_amount,
                    td.quantity,
                    p.payment_status,
                    p.rejection_reason
                  FROM transactions t
                  JOIN transaction_details td
                    ON t.id = td.transaction_id
                  LEFT JOIN LATERAL (
                      SELECT
                          payment_status,
                          rejection_reason
                      FROM payments
                      WHERE transaction_id = t.id
                      ORDER BY created_at DESC, id DESC
                      LIMIT 1
                  ) p ON TRUE
                  WHERE t.id = :transaction_id
                  AND t.user_id = :user_id";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':transaction_id' => $transactionId,
            ':user_id' => $userId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mengambil metode pembayaran yang aktif
    public function getActiveMethods()
    {
        $query = "SELECT
                    id,
                    method_name,
                    method_type,
                    account_name,
                    account_number,
                    qr_image
                  FROM payment_methods
                  WHERE is_active = TRUE
                  ORDER BY id ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Menyimpan pembayaran dan membuat notifikasi admin
    public function createPayment($transactionId, $methodId, $amount, $proofImage)
    {
        try {
            $this->db->beginTransaction();

            // Mengunci dan mengambil status serta kode invoice
            $query = "SELECT status, invoice_code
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

            $oldStatus = $transaction['status'];
            $invoiceCode = $transaction['invoice_code'];

            if ($oldStatus !== 'Menunggu Pembayaran') {
                throw new Exception(
                    'Transaksi tidak dapat dibayar kembali.'
                );
            }

            // Memastikan metode pembayaran masih aktif
            $query = "SELECT id
                      FROM payment_methods
                      WHERE id = :method_id
                      AND is_active = TRUE";

            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':method_id' => $methodId
            ]);

            if (!$stmt->fetchColumn()) {
                throw new Exception(
                    'Metode pembayaran tidak tersedia.'
                );
            }

            // Menyimpan pembayaran baru
            $query = "INSERT INTO payments
                      (
                          transaction_id,
                          payment_method_id,
                          amount,
                          proof_image
                      )
                      VALUES
                      (
                          :transaction_id,
                          :method_id,
                          :amount,
                          :proof_image
                      )";

            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':transaction_id' => $transactionId,
                ':method_id' => $methodId,
                ':amount' => $amount,
                ':proof_image' => $proofImage
            ]);

            // Memperbarui status transaksi
            $newStatus = 'Menunggu Verifikasi';

            $query = "UPDATE transactions
                      SET status = :new_status
                      WHERE id = :id";

            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':new_status' => $newStatus,
                ':id' => $transactionId
            ]);

            // Mencatat perubahan status transaksi
            $query = "INSERT INTO transaction_status_logs
                      (
                          transaction_id,
                          old_status,
                          new_status,
                          notes
                      )
                      VALUES
                      (
                          :transaction_id,
                          :old_status,
                          :new_status,
                          :notes
                      )";

            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':transaction_id' => $transactionId,
                ':old_status' => $oldStatus,
                ':new_status' => $newStatus,
                ':notes' => 'Pelanggan mengirim bukti pembayaran.'
            ]);

            // Membuat notifikasi untuk semua admin
            $query = "INSERT INTO notifications
                      (
                          user_id,
                          admin_id,
                          title,
                          message,
                          is_read
                      )
                      SELECT
                          NULL,
                          id,
                          :title,
                          :message,
                          FALSE
                      FROM admins";

            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':title' => 'Bukti Pembayaran Baru',
                ':message' => 'Pelanggan telah mengirim bukti pembayaran untuk transaksi '
                    . $invoiceCode
                    . '. Silakan periksa dan verifikasi pembayaran.'
            ]);

            // Menyelesaikan transaksi database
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
