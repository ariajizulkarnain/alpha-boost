
<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/AdminPayment.php';

class AdminPaymentController extends BaseController
{
    private function checkAdmin()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/login');
        }
    }

    // Menampilkan daftar pembayaran
    public function index()
    {
        $this->checkAdmin();

        $paymentModel = new AdminPayment();

        $payments = $paymentModel->getAllPayments();

        $this->view('admin/payments', [
            'title' => 'Daftar Pembayaran - Alpha Boost',
            'payments' => $payments
        ]);
    }

    // Menampilkan detail pembayaran
    public function detail()
    {
        $this->checkAdmin();

        $id = $_GET['id'] ?? '';

        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            die('ID pembayaran tidak valid.');
        }

        $paymentModel = new AdminPayment();

        $payment = $paymentModel->getPaymentById($id);

        if (!$payment) {
            die('Data pembayaran tidak ditemukan.');
        }

        $this->view('admin/payment_detail', [
            'title' => 'Detail Pembayaran - Alpha Boost',
            'payment' => $payment
        ]);
    }

    // Menampilkan bukti pembayaran
    public function proof()
    {
        $this->checkAdmin();

        $id = $_GET['id'] ?? '';

        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            die('ID pembayaran tidak valid.');
        }

        $paymentModel = new AdminPayment();

        $payment = $paymentModel->getPaymentById($id);

        if (!$payment || empty($payment['proof_image'])) {
            die('Bukti pembayaran tidak ditemukan.');
        }

        $fileName = basename($payment['proof_image']);

        $filePath = __DIR__ . '/../../storage/payment_proofs/' . $fileName;

        if (!is_file($filePath)) {
            die('File bukti pembayaran tidak ditemukan.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($filePath);

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!in_array($mimeType, $allowedTypes, true)) {
            die('Format bukti pembayaran tidak valid.');
        }

        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($filePath));
        header('Content-Disposition: inline; filename="' . $fileName . '"');

        readfile($filePath);
        exit;
    }

    // Memproses persetujuan atau penolakan pembayaran
    public function review()
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/alpha_boost/admin/payments');
        }

        $paymentId = $_POST['payment_id'] ?? '';
        $decision = $_POST['decision'] ?? '';
        $reason = $_POST['rejection_reason'] ?? '';

        if (
            !ctype_digit((string) $paymentId) ||
            (int) $paymentId <= 0
        ) {
            die('ID pembayaran tidak valid.');
        }

        if (!in_array($decision, ['approve', 'reject'], true)) {
            die('Keputusan pembayaran tidak valid.');
        }

        if ($decision === 'reject' && trim($reason) === '') {
            die('Alasan penolakan wajib diisi.');
        }

        $paymentModel = new AdminPayment();

        try {
            $paymentModel->reviewPayment(
                $paymentId,
                $decision,
                $_SESSION['admin_id'],
                $reason
            );

            $_SESSION['success'] = $decision === 'approve'
                ? 'Pembayaran berhasil diverifikasi.'
                : 'Pembayaran berhasil ditolak.';

            $this->redirect('/alpha_boost/admin/payments');

        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();

            $this->redirect(
                '/alpha_boost/admin/payment-detail?id=' .
                urlencode($paymentId)
            );
        }
    }
}
