<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\TaskController;
use App\Controllers\CourseController;
use App\Controllers\WeLearnController;

$router->get('/', function () {
    echo "Homepage";
});

$router->get('/login', function () {

    $controller = new AuthController();
    $controller->login();

});

$router->post('/login', function () {

    $controller = new AuthController();
    $controller->loginPost();

});

$router->get('/register', function () {

    $controller = new AuthController();
    $controller->register();

});

$router->post('/register', function () {

    $controller = new AuthController();
    $controller->registerPost();

});

$router->get('/dashboard', function () {

    if (!isset($_SESSION['user'])) {
        header('Location: /login');
        exit;
    }

    $controller = new DashboardController();
    $controller->index();

});

$router->get('/logout', function () {

    $controller = new AuthController();
    $controller->logout();

});

$router->get('/tasks', function () {

    if (!isset($_SESSION['user'])) {
        header('Location: /login');
        exit;
    }

    $controller = new TaskController();
    $controller->index();

});

$router->get('/tasks/create', function () {

    if (!isset($_SESSION['user'])) {
        header('Location: /login');
        exit;
    }

    $controller = new TaskController();
    $controller->create();

});

$router->post('/tasks/store', function () {

    if (!isset($_SESSION['user'])) {
        header('Location: /login');
        exit;
    }

    $controller = new TaskController();
    $controller->store();

});

$router->get('/tasks/edit', function () {

    $controller = new TaskController();
    $controller->edit();

});

$router->post('/tasks/update', function () {

    $controller = new TaskController();
    $controller->update();

});

$router->get('/tasks/delete', function () {

    $controller = new TaskController();
    $controller->delete();

});

$router->get('/tasks/complete', function () {

    $controller = new TaskController();
    $controller->complete();

});

$router->get('/courses', function () {

    $controller = new CourseController();
    $controller->index();

});

$router->get('/courses/create', function () {

    $controller = new CourseController();
    $controller->create();

});

$router->post('/courses/store', function () {

    $controller = new CourseController();
    $controller->store();

});

$router->get('/welearn', function () {

    $controller = new WeLearnController();
    $controller->index();

});

$router->post('/welearn/connect', function () {

    $controller = new WeLearnController();
    $controller->connect();

});

$router->get('/welearn/test', function () {

    $controller = new WeLearnController();
    $controller->testLogin();

});

$router->get('/welearn/sync-courses', function () {

    $controller = new \App\Controllers\WeLearnController();

    $userId = $_SESSION['user']['id'];

    $cookieFile = __DIR__ . '/../storage/cookies/user_' . $userId . '.txt';

    if (!file_exists($cookieFile)) {
        echo "Belum login WeLearn";
        return;
    }

    $data = $controller->syncCourses($cookieFile);

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->get('/welearn/sync-tasks', function () {

    $controller = new WeLearnController();
    $controller->syncTasks();

});

$router->get('/welearn/debug-sesskey', function () {

    $controller = new WeLearnController();
    $controller->debugSesskey();

});





