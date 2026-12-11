<?php

// Memulai session aplikasi
session_start();

// Memanggil sistem Router
require_once __DIR__ . '/core/Router.php';

// Membuat objek Router
$router = new Router();

// Memanggil daftar URL aplikasi
require_once __DIR__ . '/routes/web.php';

// Menjalankan Router
$router->dispatch();
