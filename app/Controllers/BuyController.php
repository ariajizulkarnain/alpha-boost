
<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Models/Transaction.php';

class BuyController extends BaseController
{
    // Menampilkan halaman pembelian
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/alpha_boost/login');
        }

        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            die('ID produk tidak valid.');
        }

        $productModel = new Product();
        $product = $productModel->getById($id);

        if (!$product) {
            die('Produk tidak ditemukan.');
        }

        $this->view('buy', [
            'title' => 'Pembelian - Alpha Boost',
            'product' => $product
        ]);
    }

    // Memproses pembelian
    public function store()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/alpha_boost/login');
        }

        $productId = $_POST['product_id'] ?? '';
        $gameUserId = trim($_POST['game_user_id'] ?? '');
        $gameZoneId = trim($_POST['game_zone_id'] ?? '');

        if (
            !ctype_digit((string) $productId) ||
            $gameUserId === '' ||
            $gameZoneId === ''
        ) {
            die('Data pembelian tidak lengkap atau tidak valid.');
        }

        try {
            $transactionModel = new Transaction();

            $transactionId = $transactionModel->createOrder(
                $_SESSION['user_id'],
                $productId,
                $gameUserId,
                $gameZoneId
            );

            $this->redirect(
                '/alpha_boost/payment?id=' . $transactionId
            );

        } catch (Exception $e) {
            die('Pembelian gagal: ' . $e->getMessage());
        }
    }
}
