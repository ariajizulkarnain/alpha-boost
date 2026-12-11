
<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/Product.php';

class AdminProductController extends BaseController
{
    private function checkAdmin()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/login');
        }
    }

    // Menampilkan daftar produk
    public function index()
    {
        $this->checkAdmin();

        $productModel = new Product();

        $this->view('admin/products', [
            'title' => 'Manajemen Produk - Alpha Boost',
            'products' => $productModel->getAll()
        ]);
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $this->checkAdmin();

        $productModel = new Product();

        $this->view('admin/product_form', [
            'title' => 'Tambah Produk - Alpha Boost',
            'product' => null,
            'categories' => $productModel->getCategories()
        ]);
    }

    // Menyimpan produk baru
    public function store()
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/alpha_boost/admin/products');
        }

        $data = $this->getFormData();

        if (!$data) {
            die('Data produk tidak valid.');
        }

        $productModel = new Product();

        if ($productModel->create($data)) {
            $this->redirect('/alpha_boost/admin/products');
        }

        die('Gagal menambahkan produk.');
    }

    // Menampilkan form edit produk
    public function edit()
    {
        $this->checkAdmin();

        $id = $_GET['id'] ?? '';

        if (!ctype_digit((string) $id)) {
            die('ID produk tidak valid.');
        }

        $productModel = new Product();
        $product = $this->getProductById($id);

        if (!$product) {
            die('Produk tidak ditemukan.');
        }

        $this->view('admin/product_form', [
            'title' => 'Edit Produk - Alpha Boost',
            'product' => $product,
            'categories' => $productModel->getCategories()
        ]);
    }

    // Memperbarui produk
    public function update()
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/alpha_boost/admin/products');
        }

        $id = $_POST['id'] ?? '';

        if (!ctype_digit((string) $id)) {
            die('ID produk tidak valid.');
        }

        $product = $this->getProductById($id);

        if (!$product) {
            die('Produk tidak ditemukan.');
        }

        $data = $this->getFormData($product['image'] ?? '');

        if (!$data) {
            die('Data produk tidak valid.');
        }

        $productModel = new Product();

        if ($productModel->update($id, $data)) {
            $this->redirect('/alpha_boost/admin/products');
        }

        die('Gagal memperbarui produk.');
    }

    // Mengaktifkan atau menonaktifkan produk
    public function toggle()
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/alpha_boost/admin/products');
        }

        $id = $_POST['id'] ?? '';
        $status = $_POST['status'] ?? '';

        if (
            !ctype_digit((string) $id) ||
            !in_array($status, ['0', '1'], true)
        ) {
            die('Data status produk tidak valid.');
        }

        $productModel = new Product();

        if ($productModel->setActive($id, $status === '1')) {
            $this->redirect('/alpha_boost/admin/products');
        }

        die('Gagal mengubah status produk.');
    }

    // Mengambil data produk untuk edit
    private function getProductById($id)
    {
        $productModel = new Product();

        foreach ($productModel->getAll() as $product) {
            if ((int) $product['id'] === (int) $id) {
                return $product;
            }
        }

        return null;
    }

    // Upload gambar produk
    private function uploadImage()
    {
        if (
            !isset($_FILES['image_file']) ||
            $_FILES['image_file']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            return null;
        }

        $file = $_FILES['image_file'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            die('Terjadi kesalahan saat mengunggah gambar.');
        }

        // Maksimal 2 MB
        if ($file['size'] > 2 * 1024 * 1024) {
            die('Ukuran gambar maksimal 2 MB.');
        }

        // Memeriksa tipe gambar
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        $imageInfo = getimagesize($file['tmp_name']);

        if (!$imageInfo) {
            die('File yang dipilih bukan gambar yang valid.');
        }

        $mimeType = $imageInfo['mime'];

        if (!isset($allowedTypes[$mimeType])) {
            die('Format gambar harus JPG, PNG, atau WEBP.');
        }

        // Folder penyimpanan gambar
        $uploadDirectory = __DIR__ . '/../../public/uploads/products/';

        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0755, true);
        }

        // Membuat nama file unik
        $fileName = bin2hex(random_bytes(16))
            . '.' . $allowedTypes[$mimeType];

        $destination = $uploadDirectory . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            die('Gagal menyimpan gambar produk.');
        }

        // Path yang disimpan ke database
        return 'uploads/products/' . $fileName;
    }

    // Mengambil dan memvalidasi data form
    private function getFormData($oldImage = '')
    {
        $categoryId = $_POST['category_id'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $diamondAmount = $_POST['diamond_amount'] ?? '';
        $price = $_POST['price'] ?? '';
        $description = trim($_POST['description'] ?? '');
        $isActive = $_POST['is_active'] ?? '1';

        if (
            !ctype_digit((string) $categoryId) ||
            $name === '' ||
            !ctype_digit((string) $diamondAmount) ||
            (int) $diamondAmount <= 0 ||
            !is_numeric($price) ||
            (float) $price < 0 ||
            !in_array($isActive, ['0', '1'], true)
        ) {
            return false;
        }

        // Menggunakan gambar baru jika diunggah
        $uploadedImage = $this->uploadImage();

        // Jika tidak ada gambar baru, gunakan gambar lama
        $image = $uploadedImage ?? $oldImage;

        return [
            'category_id' => (int) $categoryId,
            'name' => $name,
            'diamond_amount' => (int) $diamondAmount,
            'price' => (float) $price,
            'description' => $description,
            'image' => $image,
            'is_active' => $isActive === '1'
        ];
    }
}
