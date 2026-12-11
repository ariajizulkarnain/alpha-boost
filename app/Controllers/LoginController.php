
<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Admin.php';

class LoginController extends BaseController
{
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['admin_id'])) {
            $this->redirect('/alpha_boost/admin/dashboard');
        }

        if (isset($_SESSION['user_id'])) {
            $this->redirect('/alpha_boost/');
        }

        $this->view('login', [
            'title' => 'Login - Alpha Boost'
        ]);
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/alpha_boost/login');
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            die('Email dan password wajib diisi.');
        }

        // Periksa akun Admin terlebih dahulu
        $adminModel = new Admin();
        $admin = $adminModel->login($email, $password);

        if ($admin) {
            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];

            $this->redirect('/alpha_boost/admin/dashboard');
        }

        // Jika bukan Admin, periksa sebagai Pelanggan
        $userModel = new User();
        $user = $userModel->login($email, $password);

        if ($user) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            $this->redirect('/alpha_boost/');
        }

        die('Email atau password salah.');
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset(
            $_SESSION['user_id'],
            $_SESSION['user_name'],
            $_SESSION['user_email']
        );

        session_regenerate_id(true);

        $this->redirect('/alpha_boost/');
    }
}
