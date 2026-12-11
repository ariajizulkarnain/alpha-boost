
<?php

require_once __DIR__ . '/../../core/Database.php';

class AdminDashboard
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // Ringkasan statistik dashboard
    public function getSummary()
    {
        $query = "
            SELECT
                (SELECT COUNT(*)
                 FROM users) AS total_users,

                (SELECT COUNT(*)
                 FROM products
                 WHERE is_active = TRUE) AS total_products,

                (SELECT COUNT(*)
                 FROM transactions) AS total_transactions,

                (SELECT COUNT(*)
                 FROM transactions
                 WHERE status = 'Menunggu Pembayaran') AS pending_payment,

                (SELECT COUNT(*)
                 FROM transactions
                 WHERE status = 'Menunggu Verifikasi') AS pending_verification,

                (SELECT COUNT(*)
                 FROM transactions
                 WHERE status = 'Berhasil') AS successful_transactions,

                (
                    SELECT COUNT(*)
                    FROM transactions t
                    WHERE
                        LOWER(TRIM(COALESCE(t.status, ''))) IN ('gagal', 'dibatalkan')
                        OR EXISTS (
                            SELECT 1
                            FROM payments p
                            WHERE p.transaction_id = t.id
                              AND LOWER(TRIM(COALESCE(p.payment_status, ''))) = 'ditolak'
                        )
                ) AS failed_transactions,

                (SELECT COALESCE(SUM(total_amount), 0)
                 FROM transactions
                 WHERE status = 'Berhasil') AS total_revenue
        ";

        return $this->db->query($query)->fetch(PDO::FETCH_ASSOC);
    }

    // Transaksi terbaru
    public function getRecentTransactions()
    {
        $query = "
            SELECT
                t.id,
                t.invoice_code,
                u.name AS customer_name,
                t.total_amount,
                t.status,
                t.created_at
            FROM transactions t
            JOIN users u ON u.id = t.user_id
            ORDER BY t.created_at DESC
            LIMIT 5
        ";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Statistik transaksi 7 hari terakhir
    public function getTransactionChart()
    {
        $query = "
            SELECT
                TO_CHAR(tanggal.tanggal, 'DD Mon') AS label,
                COUNT(t.id) AS total
            FROM generate_series(
                CURRENT_DATE - INTERVAL '6 days',
                CURRENT_DATE,
                INTERVAL '1 day'
            ) AS tanggal(tanggal)
            LEFT JOIN transactions t
                ON DATE(t.created_at) = tanggal.tanggal::date
            GROUP BY tanggal.tanggal
            ORDER BY tanggal.tanggal ASC
        ";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Pendapatan 7 hari terakhir
    public function getRevenueChart()
    {
        $query = "
            SELECT
                TO_CHAR(tanggal.tanggal, 'DD Mon') AS label,
                COALESCE(SUM(t.total_amount), 0) AS total
            FROM generate_series(
                CURRENT_DATE - INTERVAL '6 days',
                CURRENT_DATE,
                INTERVAL '1 day'
            ) AS tanggal(tanggal)
            LEFT JOIN transactions t
                ON DATE(t.created_at) = tanggal.tanggal::date
                AND t.status = 'Berhasil'
            GROUP BY tanggal.tanggal
            ORDER BY tanggal.tanggal ASC
        ";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }
}
