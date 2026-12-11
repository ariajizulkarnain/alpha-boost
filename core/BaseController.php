<?php

class BaseController
{
    protected function view($view, $data = [])
    {
        $viewPath = __DIR__ . '/../app/Views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            die("Halaman tidak ditemukan: " . $view);
        }

        extract($data);

        require $viewPath;
    }

    protected function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }
}
