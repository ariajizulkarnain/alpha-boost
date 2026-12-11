
<?php

require_once __DIR__ . '/../Models/AdminPaymentMethod.php';
require_once __DIR__ . '/../../core/BaseController.php';

class AdminPaymentMethodController extends BaseController
{
    private $paymentMethod;

    public function __construct()
    {
        $this->paymentMethod = new AdminPaymentMethod();
    }

    private function checkAdmin()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/login');
        }
    }

    // Upload gambar QR pembayaran
    private function uploadQrImage($oldImage = '')
    {
        if (
            !isset($_FILES['qr_file']) ||
            $_FILES['qr_file']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return $oldImage;
        }

        $file = $_FILES['qr_file'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Gagal mengunggah gambar QR.');
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            throw new Exception('Ukuran gambar QR maksimal 2 MB.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType]) || !getimagesize($file['tmp_name'])) {
            throw new Exception('Gambar QR harus berupa JPG, PNG, atau WEBP.');
        }

        $uploadPath = __DIR__ . '/../../public/uploads/payment_methods/';

        if (!is_dir($uploadPath)) {
            if (!mkdir($uploadPath, 0755, true)) {
                throw new Exception('Folder penyimpanan gambar QR gagal dibuat.');
            }
        }

        $fileName = 'qr_' . bin2hex(random_bytes(12))
            . '.' . $allowedTypes[$mimeType];

        if (!move_uploaded_file(
            $file['tmp_name'],
            $uploadPath . $fileName
        )) {
            throw new Exception('Gagal menyimpan gambar QR.');
        }

        return 'uploads/payment_methods/' . $fileName;
    }

    // Menghapus gambar QR lama
    private function deleteOldQrImage($image)
    {
        if (empty($image)) {
            return;
        }

        $fileName = basename($image);
        $filePath = __DIR__ . '/../../public/uploads/payment_methods/' . $fileName;

        if (is_file($filePath)) {
            unlink($filePath);
        }
    }

    public function index()
    {
        $this->checkAdmin();

        $methods = $this->paymentMethod->getAll();

        $this->view('admin/payment_methods', [
            'title' => 'Manajemen Metode Pembayaran',
            'methods' => $methods
        ]);
    }

    public function create()
    {
        $this->checkAdmin();

        $this->view('admin/payment_method_form', [
            'title' => 'Tambah Metode Pembayaran',
            'method' => null
        ]);
    }

    public function store()
    {
        $this->checkAdmin();

        $data = [
            'method_name' => trim($_POST['method_name'] ?? ''),
            'method_type' => trim($_POST['method_type'] ?? ''),
            'account_name' => trim($_POST['account_name'] ?? ''),
            'account_number' => trim($_POST['account_number'] ?? ''),
            'qr_image' => '',
            'is_active' => isset($_POST['is_active'])
        ];

        if (
            $data['method_name'] === '' ||
            $data['method_type'] === '' ||
            $data['account_name'] === '' ||
            $data['account_number'] === ''
        ) {
            $_SESSION['error'] = 'Semua data wajib diisi.';
            $this->redirect('/alpha_boost/admin/payment-methods/create');
        }

        $uploadedImage = '';

        try {
            $data['qr_image'] = $this->uploadQrImage();

            $this->paymentMethod->create($data);

            $_SESSION['success'] = 'Metode pembayaran berhasil ditambahkan.';
            $this->redirect('/alpha_boost/admin/payment-methods');

        } catch (Exception $e) {
            if (!empty($data['qr_image'])) {
                $this->deleteOldQrImage($data['qr_image']);
            }

            $_SESSION['error'] = $e->getMessage();
            $this->redirect('/alpha_boost/admin/payment-methods/create');
        }
    }

    public function edit()
    {
        $this->checkAdmin();

        $id = $_GET['id'] ?? null;
        $method = $id ? $this->paymentMethod->getById($id) : null;

        if (!$method) {
            $this->redirect('/alpha_boost/admin/payment-methods');
        }

        $this->view('admin/payment_method_form', [
            'title' => 'Edit Metode Pembayaran',
            'method' => $method
        ]);
    }

    public function update()
    {
        $this->checkAdmin();

        $id = $_POST['id'] ?? null;

        if (!$id || !$this->paymentMethod->getById($id)) {
            $this->redirect('/alpha_boost/admin/payment-methods');
        }

        $oldMethod = $this->paymentMethod->getById($id);

        $data = [
            'method_name' => trim($_POST['method_name'] ?? ''),
            'method_type' => trim($_POST['method_type'] ?? ''),
            'account_name' => trim($_POST['account_name'] ?? ''),
            'account_number' => trim($_POST['account_number'] ?? ''),
            'qr_image' => $oldMethod['qr_image'] ?? '',
            'is_active' => isset($_POST['is_active'])
        ];

        if (
            $data['method_name'] === '' ||
            $data['method_type'] === '' ||
            $data['account_name'] === '' ||
            $data['account_number'] === ''
        ) {
            $_SESSION['error'] = 'Semua data wajib diisi.';
            $this->redirect('/alpha_boost/admin/payment-methods/edit?id=' . $id);
        }

        try {
            $data['qr_image'] = $this->uploadQrImage($data['qr_image']);

            $this->paymentMethod->update($id, $data);

            // Hapus gambar lama jika diganti dengan gambar baru
            if (
                !empty($oldMethod['qr_image']) &&
                $oldMethod['qr_image'] !== $data['qr_image']
            ) {
                $this->deleteOldQrImage($oldMethod['qr_image']);
            }

            $_SESSION['success'] = 'Metode pembayaran berhasil diperbarui.';
            $this->redirect('/alpha_boost/admin/payment-methods');

        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            $this->redirect('/alpha_boost/admin/payment-methods/edit?id=' . $id);
        }
    }

    public function toggle()
    {
        $this->checkAdmin();

        $id = $_POST['id'] ?? null;
        $status = ($_POST['status'] ?? '') === 'true';

        if ($id && $this->paymentMethod->getById($id)) {
            $this->paymentMethod->setActive($id, $status);
        }

        $this->redirect('/alpha_boost/admin/payment-methods');
    }
}
