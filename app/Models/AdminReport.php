
<?php

require_once __DIR__ . '/../../core/Database.php';

class AdminReport
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // Mengambil ringkasan laporan penjualan
    public function getSummary($startDate, $endDate)
    {
        $query = "
            SELECT
                COUNT(*) AS total_transactions,
                COALESCE(SUM(total_amount), 0) AS total_revenue
            FROM transactions
            WHERE status = 'Berhasil'
            AND created_at >= CAST(:start_date AS DATE)
            AND created_at < CAST(:end_date AS DATE) + INTERVAL '1 day'
        ";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':start_date' => $startDate,
            ':end_date' => $endDate
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mengambil daftar transaksi berhasil
    public function getTransactions($startDate, $endDate)
    {
        $query = "
            SELECT
                t.invoice_code,
                u.name AS customer_name,
                t.total_amount,
                t.status,
                t.created_at
            FROM transactions t
            JOIN users u ON u.id = t.user_id
            WHERE t.status = 'Berhasil'
            AND t.created_at >= CAST(:start_date AS DATE)
            AND t.created_at < CAST(:end_date AS DATE) + INTERVAL '1 day'
            ORDER BY t.created_at DESC
        ";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':start_date' => $startDate,
            ':end_date' => $endDate
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Rekap pendapatan per hari
    public function getDailyRevenue($startDate, $endDate)
    {
        $query = "
            SELECT
                DATE(created_at) AS tanggal,
                COUNT(*) AS total_transactions,
                COALESCE(SUM(total_amount), 0) AS total_revenue
            FROM transactions
            WHERE status = 'Berhasil'
            AND created_at >= CAST(:start_date AS DATE)
            AND created_at < CAST(:end_date AS DATE) + INTERVAL '1 day'
            GROUP BY DATE(created_at)
            ORDER BY DATE(created_at) ASC
        ";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            ':start_date' => $startDate,
            ':end_date' => $endDate
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
