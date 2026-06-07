<?php

namespace App\Core;

class Controller
{
    public function view($view, $data = [])
    {
        extract($data);

        require_once __DIR__ . '/../views/' . $view . '.php';
    }

    public function dashboard($view, $data = [])
    {
        extract($data);

        ob_start();

        require_once __DIR__ . '/../views/' . $view . '.php';

        $content = ob_get_clean();

        require_once __DIR__ . '/../views/layouts/dashboard.php';
    }
}