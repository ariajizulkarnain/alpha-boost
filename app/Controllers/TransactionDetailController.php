
<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/Transaction.php';

class TransactionDetailController extends BaseController
{
    // Menampilkan detail transaksi pelanggan
    public function index()
    {
        // Memeriksa login pelanggan
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/alpha_boost/login');
        }

        // Mengambil ID transaksi dari URL
        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            die('ID transaksi tidak valid.');
        }

        // Mengambil detail transaksi
        $transactionModel = new Transaction();

        $transaction = $transactionModel->getTransactionDetail(
            $id,
            $_SESSION['user_id']
        );

        // Memeriksa kepemilikan transaksi
        if (!$transaction) {
            http_response_code(404);
            die('Transaksi tidak ditemukan.');
        }

        // Menampilkan halaman detail
        $this->view('transaction_detail', [
            'title' => 'Detail Transaksi - Alpha Boost',
            'transaction' => $transaction
        ]);
    }
}
