<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/User.php';

class RegisterController extends BaseController
{
    public function index()
    {
        $this->view('register', [
            'title' => 'Daftar - Alpha Boost'
        ]);
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/alpha_boost/register');
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' ||
            $phone === '' || $password === '') {
            die('Semua kolom wajib diisi.');
        }

        $user = new User();

        try {
            $user->register($name, $email, $phone, $password);

            $this->redirect('/alpha_boost/');

        } catch (PDOException $e) {
            die('Pendaftaran gagal: ' . $e->getMessage());
        }
    }
}
