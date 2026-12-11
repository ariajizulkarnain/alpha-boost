
<?php

require_once __DIR__ . '/../../core/Database.php';

class AdminPayment
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // Mengambil seluruh data pembayaran
    public function getAllPayments()
    {
        $query = "SELECT
                    p.id AS payment_id,
                    p.amount,
                    p.proof_image,
                    p.payment_status,
                    p.created_at AS payment_date,
                    t.id AS transaction_id,
                    t.invoice_code,
                    t.status AS transaction_status,
                    u.name AS customer_name,
                    u.email AS customer_email,
                    pm.method_name
                  FROM payments p
                  JOIN transactions t
                    ON p.transaction_id = t.id
                  JOIN users u
                    ON t.user_id = u.id
                  JOIN payment_methods pm
                    ON p.payment_method_id = pm.id
                  ORDER BY p.created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil detail satu pembayaran
    public function getPaymentById($id)
    {
        $query = "SELECT
                    p.*,
                    t.invoice_code,
                    t.status AS transaction_status,
                    u.name AS customer_name,
                    u.email AS customer_email,
                    pm.method_name
                  FROM payments p
                  JOIN transactions t
                    ON p.transaction_id = t.id
                  JOIN users u
                    ON t.user_id = u.id
                  JOIN payment_methods pm
                    ON p.payment_method_id = pm.id
                  WHERE p.id = :id";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Memverifikasi atau menolak pembayaran
    public function reviewPayment($paymentId, $decision, $adminId = null, $reason = null)
    {
        try {
            $this->db->beginTransaction();

            // Mengunci data pembayaran dan transaksi
            $query = "SELECT
                        p.id,
                        p.transaction_id,
                        p.payment_status,
                        t.status AS transaction_status,
                        t.user_id,
                        t.invoice_code
                      FROM payments p
                      JOIN transactions t
                        ON p.transaction_id = t.id
                      WHERE p.id = :id
                      FOR UPDATE OF p, t";

            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':id' => $paymentId
            ]);

            $payment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$payment) {
                throw new Exception('Pembayaran tidak ditemukan.');
            }

            if (
                $payment['payment_status'] !== 'Menunggu' ||
                $payment['transaction_status'] !== 'Menunggu Verifikasi'
            ) {
                throw new Exception('Pembayaran sudah diproses sebelumnya.');
            }

            $oldStatus = $payment['transaction_status'];

            if ($decision === 'approve') {

                // Pembayaran diterima
                $paymentStatus = 'Diverifikasi';
                $newStatus = 'Diproses';
                $reason = null;
                $notes = 'Pembayaran berhasil diverifikasi oleh Admin.';

                $notificationTitle = 'Pembayaran Berhasil Diverifikasi';
                $notificationMessage =
                    'Pembayaran untuk transaksi ' .
                    $payment['invoice_code'] .
                    ' telah disetujui oleh admin. Pesanan kamu sedang diproses.';

            } elseif ($decision === 'reject') {

                // Pembayaran ditolak
                if (trim((string) $reason) === '') {
                    throw new Exception('Alasan penolakan wajib diisi.');
                }

                $paymentStatus = 'Ditolak';
                $newStatus = 'Menunggu Pembayaran';
                $notes = 'Pembayaran ditolak: ' . $reason;

                $notificationTitle = 'Pembayaran Ditolak';
                $notificationMessage =
                    'Pembayaran untuk transaksi ' .
                    $payment['invoice_code'] .
                    ' ditolak oleh admin. Alasan: ' . $reason .
                    '. Silakan unggah ulang bukti pembayaran.';

            } else {
                throw new Exception('Keputusan pembayaran tidak valid.');
            }

            // Memperbarui data pembayaran
            $query = "UPDATE payments
                      SET payment_status = :payment_status,
                          verified_by = :admin_id,
                          verified_at = NOW(),
                          rejection_reason = :reason
                      WHERE id = :id";

            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':payment_status' => $paymentStatus,
                ':admin_id' => $adminId,
                ':reason' => $reason,
                ':id' => $paymentId
            ]);

            // Memperbarui status transaksi
            $query = "UPDATE transactions
                      SET status = :new_status
                      WHERE id = :transaction_id";

            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':new_status' => $newStatus,
                ':transaction_id' => $payment['transaction_id']
            ]);

            // Mencatat riwayat perubahan status
            $query = "INSERT INTO transaction_status_logs
                      (transaction_id, admin_id, old_status, new_status, notes)
                      VALUES
                      (:transaction_id, :admin_id, :old_status, :new_status, :notes)";

            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':transaction_id' => $payment['transaction_id'],
                ':admin_id' => $adminId,
                ':old_status' => $oldStatus,
                ':new_status' => $newStatus,
                ':notes' => $notes
            ]);

            // Membuat notifikasi untuk pelanggan
            $query = "INSERT INTO notifications
                      (user_id, admin_id, title, message, is_read)
                      VALUES
                      (:user_id, NULL, :title, :message, FALSE)";

            $stmt = $this->db->prepare($query);

            $stmt->execute([
                ':user_id' => $payment['user_id'],
                ':title' => $notificationTitle,
                ':message' => $notificationMessage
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
