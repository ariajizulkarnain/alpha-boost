<?php

require_once __DIR__ . '/../../core/BaseController.php';
require_once __DIR__ . '/../Models/Product.php';

class HomeController extends BaseController
{
    public function index()
    {
        $productModel = new Product();
        $products = $productModel->getAllActive();

        $this->view('home', [
            'title' => 'Alpha Boost - Top Up Mobile Legends',
            'products' => $products
        ]);
    }
}