
<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/Transaction.php';

class TransactionController extends BaseController
{
    // Menampilkan riwayat transaksi pelanggan
    public function index()
    {
        // Memeriksa apakah pelanggan sudah login
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/alpha_boost/login');
        }

        // Mengambil data transaksi pelanggan
        $transactionModel = new Transaction();

        $transactions = $transactionModel->getUserTransactions(
            $_SESSION['user_id']
        );

        // Menampilkan halaman riwayat transaksi
        $this->view('transaction_history', [
            'title' => 'Riwayat Transaksi - Alpha Boost',
            'transactions' => $transactions
        ]);
    }
}
