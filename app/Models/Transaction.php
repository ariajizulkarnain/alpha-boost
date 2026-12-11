
<?php

require_once __DIR__ . '/../../core/Database.php';

class Transaction
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // Membuat transaksi pembelian
    public function createOrder($userId, $productId, $gameUserId, $gameZoneId)
    {
        try {
            $this->db->beginTransaction();

            // Ambil data produk dari database
            $query = "SELECT *
                      FROM products
                      WHERE id = :id
                      AND is_active = TRUE";

            $stmt = $this->db->prepare($query);
            $stmt->execute([':id' => $productId]);

            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                throw new Exception('Produk tidak ditemukan.');
            }

            $price = $product['price'];

            // Membuat kode invoice
            $invoice = 'INV-AB-' . date('YmdHis') . '-' . random_int(100, 999);

            // Menyimpan transaksi
            $query = "INSERT INTO transactions
                      (
                          user_id,
                          invoice_code,
                          game_user_id,
                          game_zone_id,
                          total_amount,
                          status,
                          expires_at
                      )
                      VALUES
                      (
                          :user_id,
                          :invoice,
                          :game_user_id,
                          :game_zone_id,
                          :total_amount,
                          'Menunggu Pembayaran',
                          NOW() + INTERVAL '1 day'
                      )
                      RETURNING id";

            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':user_id' => $userId,
                ':invoice' => $invoice,
                ':game_user_id' => $gameUserId,
                ':game_zone_id' => $gameZoneId,
                ':total_amount' => $price
            ]);

            $transactionId = $stmt->fetchColumn();

            // Menyimpan detail transaksi
            $query = "INSERT INTO transaction_details
                      (
                          transaction_id,
                          product_id,
                          product_name,
                          diamond_amount,
                          quantity,
                          unit_price,
                          subtotal
                      )
                      VALUES
                      (
                          :transaction_id,
                          :product_id,
                          :product_name,
                          :diamond_amount,
                          1,
                          :unit_price,
                          :subtotal
                      )";

            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':transaction_id' => $transactionId,
                ':product_id' => $product['id'],
                ':product_name' => $product['name'],
                ':diamond_amount' => $product['diamond_amount'],
                ':unit_price' => $price,
                ':subtotal' => $price
            ]);

            $this->db->commit();

            return $transactionId;

        } catch (Exception $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // Mengambil riwayat transaksi pelanggan
    public function getUserTransactions($userId)
    {
        $query = "SELECT
                    t.id,
                    t.invoice_code,
                    t.total_amount,
                    t.status,
                    t.created_at,
                    td.product_name,
                    td.diamond_amount,
                    td.quantity,
                    p.payment_status,
                    p.rejection_reason
                  FROM transactions t

                  LEFT JOIN transaction_details td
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

                  WHERE t.user_id = :user_id

                  ORDER BY t.created_at DESC";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil detail transaksi pelanggan
    public function getTransactionDetail($transactionId, $userId)
    {
        $query = "SELECT
                    t.id,
                    t.invoice_code,
                    t.game_user_id,
                    t.game_zone_id,
                    t.total_amount,
                    t.status,
                    t.expires_at,
                    t.created_at,
                    td.product_name,
                    td.diamond_amount,
                    td.quantity,
                    td.unit_price,
                    td.subtotal,
                    p.payment_status,
                    p.proof_image,
                    p.amount AS payment_amount,
                    p.rejection_reason,
                    pm.method_name
                  FROM transactions t

                  LEFT JOIN transaction_details td
                    ON t.id = td.transaction_id

                  LEFT JOIN LATERAL (
                      SELECT *
                      FROM payments
                      WHERE transaction_id = t.id
                      ORDER BY created_at DESC, id DESC
                      LIMIT 1
                  ) p ON TRUE

                  LEFT JOIN payment_methods pm
                    ON p.payment_method_id = pm.id

                  WHERE t.id = :transaction_id
                  AND t.user_id = :user_id";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':transaction_id' => $transactionId,
            ':user_id' => $userId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
