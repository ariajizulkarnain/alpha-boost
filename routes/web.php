
<?php

// Memanggil seluruh Controller
require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/RegisterController.php';
require_once __DIR__ . '/../app/Controllers/LoginController.php';
require_once __DIR__ . '/../app/Controllers/BuyController.php';
require_once __DIR__ . '/../app/Controllers/PaymentController.php';
require_once __DIR__ . '/../app/Controllers/AdminPaymentController.php';
require_once __DIR__ . '/../app/Controllers/AdminController.php';
require_once __DIR__ . '/../app/Controllers/TransactionController.php';
require_once __DIR__ . '/../app/Controllers/TransactionDetailController.php';
require_once __DIR__ . '/../app/Controllers/NotificationController.php';
require_once __DIR__ . '/../app/Controllers/AdminProductController.php';
require_once __DIR__ . '/../app/Controllers/AdminTransactionController.php';
require_once __DIR__ . '/../app/Controllers/AdminTransactionLogController.php';
require_once __DIR__ . '/../app/Controllers/AdminReportController.php';
require_once __DIR__ . '/../app/Controllers/AdminPaymentMethodController.php';


// HALAMAN UTAMA
$router->get('/', function () {
    $home = new HomeController();
    $home->index();
});


// REGISTER
$router->get('/register', function () {
    $register = new RegisterController();
    $register->index();
});

$router->post('/register', function () {
    $register = new RegisterController();
    $register->register();
});


// LOGIN GABUNGAN ADMIN DAN PELANGGAN
$router->get('/login', function () {
    $login = new LoginController();
    $login->index();
});

$router->post('/login', function () {
    $login = new LoginController();
    $login->login();
});


// LOGIN ADMIN LAMA DIARAHKAN KE LOGIN GABUNGAN
$router->get('/admin/login', function () {
    header('Location: /alpha_boost/login');
    exit;
});

$router->post('/admin/login', function () {
    $login = new LoginController();
    $login->login();
});


// LOGOUT PELANGGAN
$router->get('/logout', function () {
    $login = new LoginController();
    $login->logout();
});


// PEMBELIAN DIAMOND
$router->get('/buy', function () {
    $buy = new BuyController();
    $buy->index();
});

$router->post('/buy', function () {
    $buy = new BuyController();
    $buy->store();
});


// PEMBAYARAN PELANGGAN
$router->get('/payment', function () {
    $payment = new PaymentController();
    $payment->index();
});

$router->post('/payment', function () {
    $payment = new PaymentController();
    $payment->store();
});


// RIWAYAT TRANSAKSI PELANGGAN
$router->get('/transactions', function () {
    $transaction = new TransactionController();
    $transaction->index();
});


// DETAIL TRANSAKSI PELANGGAN
$router->get('/transaction-detail', function () {
    $transactionDetail = new TransactionDetailController();
    $transactionDetail->index();
});


// NOTIFIKASI PELANGGAN
$router->get('/notifications', function () {
    $notification = new NotificationController();
    $notification->index();
});

$router->post('/notification-read', function () {
    $notification = new NotificationController();
    $notification->markAsRead();
});


// LOGOUT ADMIN
$router->get('/admin/logout', function () {
    $admin = new AdminController();
    $admin->logout();
});


// DASHBOARD ADMIN
$router->get('/admin/dashboard', function () {
    $admin = new AdminController();
    $admin->dashboard();
});


// PROFIL ADMIN
$router->get('/admin/profile', function () {
    $admin = new AdminController();
    $admin->profile();
});

$router->post('/admin/profile/update', function () {
    $admin = new AdminController();
    $admin->updateProfile();
});

$router->post('/admin/profile/password', function () {
    $admin = new AdminController();
    $admin->updatePassword();
});


// NOTIFIKASI ADMIN
$router->get('/admin/notifications', function () {
    $notification = new NotificationController();
    $notification->adminIndex();
});

$router->post('/admin/notification-read', function () {
    $notification = new NotificationController();
    $notification->adminMarkAsRead();
});


// ADMIN - MANAJEMEN PRODUK
$router->get('/admin/products', function () {
    $product = new AdminProductController();
    $product->index();
});

$router->get('/admin/products/create', function () {
    $product = new AdminProductController();
    $product->create();
});

$router->post('/admin/products/store', function () {
    $product = new AdminProductController();
    $product->store();
});

$router->get('/admin/products/edit', function () {
    $product = new AdminProductController();
    $product->edit();
});

$router->post('/admin/products/update', function () {
    $product = new AdminProductController();
    $product->update();
});

$router->post('/admin/products/toggle', function () {
    $product = new AdminProductController();
    $product->toggle();
});


// ADMIN - MANAJEMEN TRANSAKSI
$router->get('/admin/transactions', function () {
    $transaction = new AdminTransactionController();
    $transaction->index();
});

$router->get('/admin/transactions/detail', function () {
    $transaction = new AdminTransactionController();
    $transaction->detail();
});

// ADMIN - MENYELESAIKAN TRANSAKSI
$router->post('/admin/transactions/complete', function () {
    $transaction = new AdminTransactionController();
    $transaction->complete();
});


// ADMIN - RIWAYAT PERUBAHAN STATUS TRANSAKSI
$router->get('/admin/transaction-logs', function () {
    $log = new AdminTransactionLogController();
    $log->index();
});

$router->get('/admin/transaction-logs/detail', function () {
    $log = new AdminTransactionLogController();
    $log->detail();
});


// ADMIN - LAPORAN PENJUALAN
$router->get('/admin/reports', function () {
    $report = new AdminReportController();
    $report->index();
});

// ADMIN - EXPORT LAPORAN PDF
$router->get('/admin/reports/export-pdf', function () {
    $report = new AdminReportController();
    $report->exportPdf();
});


// ADMIN - DAFTAR PEMBAYARAN
$router->get('/admin/payments', function () {
    $adminPayment = new AdminPaymentController();
    $adminPayment->index();
});


// ADMIN - DETAIL PEMBAYARAN
$router->get('/admin/payment-detail', function () {
    $adminPayment = new AdminPaymentController();
    $adminPayment->detail();
});


// ADMIN - GAMBAR BUKTI PEMBAYARAN
$router->get('/admin/payment-proof', function () {
    $adminPayment = new AdminPaymentController();
    $adminPayment->proof();
});


// ADMIN - VERIFIKASI PEMBAYARAN
$router->post('/admin/payment-review', function () {
    $adminPayment = new AdminPaymentController();
    $adminPayment->review();
});


// ADMIN - MANAJEMEN METODE PEMBAYARAN
$router->get('/admin/payment-methods', function () {
    $controller = new AdminPaymentMethodController();
    $controller->index();
});

$router->get('/admin/payment-methods/create', function () {
    $controller = new AdminPaymentMethodController();
    $controller->create();
});

$router->post('/admin/payment-methods/store', function () {
    $controller = new AdminPaymentMethodController();
    $controller->store();
});

$router->get('/admin/payment-methods/edit', function () {
    $controller = new AdminPaymentMethodController();
    $controller->edit();
});

$router->post('/admin/payment-methods/update', function () {
    $controller = new AdminPaymentMethodController();
    $controller->update();
});

$router->post('/admin/payment-methods/toggle', function () {
    $controller = new AdminPaymentMethodController();
    $controller->toggle();
});
