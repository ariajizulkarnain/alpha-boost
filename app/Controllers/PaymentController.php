
<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/Payment.php';

class PaymentController extends BaseController
{
    // Menampilkan halaman pembayaran
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/alpha_boost/login');
        }

        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            die('ID transaksi tidak valid.');
        }

        $paymentModel = new Payment();

        $transaction = $paymentModel->getTransaction(
            $id,
            $_SESSION['user_id']
        );

        if (!$transaction) {
            die('Transaksi tidak ditemukan.');
        }

        $methods = $paymentModel->getActiveMethods();

        $this->view('payment', [
            'title' => 'Pembayaran - Alpha Boost',
            'transaction' => $transaction,
            'methods' => $methods
        ]);
    }

    // Memproses pembayaran
    public function store()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/alpha_boost/login');
        }

        $transactionId = $_POST['transaction_id'] ?? '';
        $methodId = $_POST['payment_method_id'] ?? '';

        if (
            !ctype_digit((string) $transactionId) ||
            !ctype_digit((string) $methodId)
        ) {
            die('Data pembayaran tidak valid.');
        }

        $paymentModel = new Payment();

        // Pastikan transaksi milik pelanggan yang login
        $transaction = $paymentModel->getTransaction(
            $transactionId,
            $_SESSION['user_id']
        );

        if (!$transaction) {
            die('Transaksi tidak ditemukan.');
        }

        // Pastikan metode pembayaran masih aktif
        $methods = $paymentModel->getActiveMethods();

        $validMethod = false;

        foreach ($methods as $method) {
            if ((string) $method['id'] === (string) $methodId) {
                $validMethod = true;
                break;
            }
        }

        if (!$validMethod) {
            die('Metode pembayaran tidak tersedia.');
        }

        // Periksa file bukti pembayaran
        if (
            !isset($_FILES['proof_image']) ||
            $_FILES['proof_image']['error'] !== UPLOAD_ERR_OK
        ) {
            die('Bukti pembayaran wajib diunggah.');
        }

        $file = $_FILES['proof_image'];

        // Maksimal ukuran file 2 MB
        if ($file['size'] > 2 * 1024 * 1024) {
            die('Ukuran file maksimal 2 MB.');
        }

        // Validasi jenis file
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            die('File harus berupa JPG, PNG, atau WEBP.');
        }

        // Buat nama file unik
        $fileName = 'payment_' . bin2hex(random_bytes(12))
                  . '.' . $allowedTypes[$mimeType];

        $uploadPath = __DIR__ . '/../../storage/payment_proofs/';

        if (!is_dir($uploadPath)) {
            die('Folder penyimpanan bukti pembayaran tidak ditemukan.');
        }

        if (!move_uploaded_file(
            $file['tmp_name'],
            $uploadPath . $fileName
        )) {
            die('Gagal mengunggah bukti pembayaran.');
        }

        try {
            $paymentModel->createPayment(
                $transactionId,
                $methodId,
                $transaction['total_amount'],
                $fileName
            );

            $this->redirect('/alpha_boost/');

        } catch (Exception $e) {
            // Hapus file jika penyimpanan database gagal
            if (file_exists($uploadPath . $fileName)) {
                unlink($uploadPath . $fileName);
            }

            die('Pembayaran gagal disimpan: ' . $e->getMessage());
        }
    }
}
