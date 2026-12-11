
<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/AdminTransaction.php';

class AdminTransactionController extends BaseController
{
    private function checkAdmin()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/login');
        }
    }

    // Halaman daftar transaksi
    public function index()
    {
        $this->checkAdmin();

        $transactionModel = new AdminTransaction();

        $this->view('admin/transactions', [
            'title' => 'Manajemen Transaksi - Alpha Boost',
            'transactions' => $transactionModel->getAll()
        ]);
    }

    // Halaman detail transaksi
    public function detail()
    {
        $this->checkAdmin();

        $id = $_GET['id'] ?? '';

        if (!ctype_digit((string) $id)) {
            die('ID transaksi tidak valid.');
        }

        $transactionModel = new AdminTransaction();
        $transaction = $transactionModel->getById($id);

        if (!$transaction) {
            die('Transaksi tidak ditemukan.');
        }

        $this->view('admin/transaction_detail', [
            'title' => 'Detail Transaksi - Alpha Boost',
            'transaction' => $transaction
        ]);
    }


public function complete()
{
    $this->checkAdmin();

    // Pastikan hanya menerima request POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->redirect('/alpha_boost/admin/transactions');
        return;
    }

    // Ambil ID transaksi
    $id = $_POST['transaction_id'] ?? '';

    if (!ctype_digit((string) $id) || (int) $id <= 0) {
        $_SESSION['error'] = 'ID transaksi tidak valid.';
        $this->redirect('/alpha_boost/admin/transactions');
        return;
    }

    $transactionModel = new AdminTransaction();

    try {
        $transactionModel->completeOrder(
            (int) $id,
            $_SESSION['admin_id']
        );

        $_SESSION['success'] = 'Pesanan berhasil diselesaikan.';
    } catch (Exception $e) {
        $_SESSION['error'] = $e->getMessage();
    }

    $this->redirect(
        '/alpha_boost/admin/transactions/detail?id=' . urlencode($id)
    );
}
}
