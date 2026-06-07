<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| BASE URL
|--------------------------------------------------------------------------
|
| Sesuaikan dengan folder project di htdocs
|
*/

define(
    'BASE_URL',
    'http://localhost:8000'
);

/*
|--------------------------------------------------------------------------
| REMEMBER LOGIN
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION['user'])
    &&
    isset($_COOKIE['remember_user'])
) {

    $_SESSION['user'] = json_decode(
        $_COOKIE['remember_user'],
        true
    );
}

/*
|--------------------------------------------------------------------------
| AUTOLOAD
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;

/*
|--------------------------------------------------------------------------
| ROUTER
|--------------------------------------------------------------------------
*/

$router = new Router();

require_once __DIR__ . '/../routes/web.php';

$router->dispatch();