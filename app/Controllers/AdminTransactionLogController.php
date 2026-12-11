
<?php
require_once __DIR__ . '/../Models/AdminTransactionLog.php';
require_once __DIR__ . '/../../core/BaseController.php';

class AdminTransactionLogController extends BaseController
{
    private $logModel;

    public function __construct()
    {
        $this->logModel = new AdminTransactionLog();
    }

    private function checkAdmin()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/login');
        }
    }

    public function index()
    {
        $this->checkAdmin();

        $logs = $this->logModel->getAll();

        $this->view('admin/transaction_logs', [
            'title' => 'Riwayat Perubahan Status Transaksi',
            'logs' => $logs
        ]);
    }

    public function detail()
    {
        $this->checkAdmin();

        $transactionId = $_GET['id'] ?? null;

        if (!$transactionId || !ctype_digit((string) $transactionId)) {
            $this->redirect('/alpha_boost/admin/transaction-logs');
        }

        $logs = $this->logModel->getByTransactionId($transactionId);

        $this->view('admin/transaction_log_detail', [
            'title' => 'Detail Riwayat Status Transaksi',
            'logs' => $logs
        ]);
    }
}
