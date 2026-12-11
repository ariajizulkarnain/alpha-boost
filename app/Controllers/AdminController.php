
<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/Admin.php';
require_once __DIR__ . '/../Models/AdminDashboard.php';
require_once __DIR__ . '/../Models/Notification.php';

class AdminController extends BaseController
{
    // Menampilkan halaman login Admin
    public function index()
    {
        if (isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/dashboard');
        }

        $this->view('admin/login', [
            'title' => 'Login Admin - Alpha Boost'
        ]);
    }

    // Memproses login Admin
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/alpha_boost/admin/login');
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            die('Email dan password wajib diisi.');
        }

        $adminModel = new Admin();
        $admin = $adminModel->login($email, $password);

        if ($admin) {
            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];

            $this->redirect('/alpha_boost/admin/dashboard');
        }

        die('Email atau password Admin salah.');
    }

    // Menampilkan Dashboard Admin
    public function dashboard()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/login');
        }

        $dashboardModel = new AdminDashboard();
        $notificationModel = new Notification();

        $unreadNotificationCount =
            $notificationModel->countUnreadAdminNotifications(
                $_SESSION['admin_id']
            );

        $this->view('admin/dashboard', [
            'title' => 'Dashboard Admin - Alpha Boost',
            'summary' => $dashboardModel->getSummary(),
            'recentTransactions' => $dashboardModel->getRecentTransactions(),
            'transactionChart' => $dashboardModel->getTransactionChart(),
            'revenueChart' => $dashboardModel->getRevenueChart(),
            'unreadNotificationCount' => $unreadNotificationCount
        ]);
    }

    // Menampilkan profil Admin
    public function profile()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/login');
        }

        $adminModel = new Admin();
        $admin = $adminModel->getById($_SESSION['admin_id']);

        if (!$admin) {
            die('Profil Admin tidak ditemukan.');
        }

        $this->view('admin/profile', [
            'title' => 'Profil Admin - Alpha Boost',
            'admin' => $admin
        ]);
    }

    // Memproses perubahan profil Admin
    public function updateProfile()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/alpha_boost/admin/profile');
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die('Nama wajib diisi dan email harus valid.');
        }

        $adminModel = new Admin();

        try {
            $adminModel->updateProfile(
                $_SESSION['admin_id'],
                $name,
                $email
            );

            $_SESSION['admin_name'] = $name;
            $_SESSION['admin_email'] = $email;

            $this->redirect('/alpha_boost/admin/profile');
        } catch (PDOException $e) {
            die('Gagal memperbarui profil. Pastikan email belum digunakan.');
        }
    }

    // Memproses perubahan password Admin
    public function updatePassword()
    {
        if (!isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/login');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/alpha_boost/admin/profile');
        }

        $oldPassword = $_POST['old_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($oldPassword === '' || $newPassword === '' || $confirmPassword === '') {
            die('Semua kolom password wajib diisi.');
        }

        if (strlen($newPassword) < 8) {
            die('Password baru minimal 8 karakter.');
        }

        if ($newPassword !== $confirmPassword) {
            die('Konfirmasi password tidak cocok.');
        }

        $adminModel = new Admin();

        $success = $adminModel->changePassword(
            $_SESSION['admin_id'],
            $oldPassword,
            $newPassword
        );

        if (!$success) {
            die('Password lama yang kamu masukkan salah.');
        }

        $this->redirect('/alpha_boost/admin/profile');
    }

    // Logout Admin
    public function logout()
    {
        unset(
            $_SESSION['admin_id'],
            $_SESSION['admin_name'],
            $_SESSION['admin_email']
        );

        session_regenerate_id(true);

        $this->redirect('/alpha_boost/admin/login');
    }
}
