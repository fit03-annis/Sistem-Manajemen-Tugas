<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get($path, $callback)
    {
        $this->routes['GET'][$path] = $callback;
    }

    public function post($path, $callback)
    {
        $this->routes['POST'][$path] = $callback;
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];

        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // =========================
        // BASE PATH PROJECT
        // =========================

        $basePath =
            '/pemrogweb/welearn-task-management/public';

        // hapus base path
        if (str_starts_with($uri, $basePath)) {

            $uri = substr($uri, strlen($basePath));
        }

        // hapus index.php
        $uri = str_replace('/index.php', '', $uri);

        // default root
        if ($uri === '') {
            $uri = '/';
        }

        // =========================
        // DEBUG
        // =========================

        echo "URI: " . $uri . "<hr>";

        // =========================
        // ROUTE CHECK
        // =========================

        if (isset($this->routes[$method][$uri])) {

            call_user_func(
                $this->routes[$method][$uri]
            );

            return;
        }

        http_response_code(404);

        echo "404 Not Found";
    }
}