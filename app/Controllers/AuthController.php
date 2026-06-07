<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;

class AuthController extends Controller
{
    public function login()
    {
        $this->view('auth/login');
    }

    public function register()
    {
        $this->view('auth/register');
    }

    public function loginPost()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $db = Database::connect();

        $query = "SELECT * FROM users
                  WHERE email = :email";

        $stmt = $db->prepare($query);

        $stmt->execute([
            'email' => $email
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {

            die("Email tidak ditemukan");
        }

        if (
            !password_verify(
                $password,
                $user['password']
            )
        ) {

            die("Password salah");
        }

        /*
        |--------------------------------------------------------------------------
        | SESSION LOGIN
        |--------------------------------------------------------------------------
        */

        $_SESSION['user'] = [

            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ];

        /*
        |--------------------------------------------------------------------------
        | REMEMBER ME
        |--------------------------------------------------------------------------
        */

        if (isset($_POST['remember'])) {

            setcookie(
                'remember_user',
                json_encode($_SESSION['user']),
                time() + (86400 * 30),
                "/"
            );
        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECT DASHBOARD
        |--------------------------------------------------------------------------
        */

        header(
            'Location: ' .
            BASE_URL .
            '/dashboard'
        );

        exit;
    }

    public function registerPost()
    {
        $name = $_POST['name'];

        $email = $_POST['email'];

        $password = $_POST['password'];

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $db = Database::connect();

        $query = "INSERT INTO users
                  (
                    name,
                    email,
                    password
                  )
                  VALUES
                  (
                    :name,
                    :email,
                    :password
                  )";

        $stmt = $db->prepare($query);

        $stmt->execute([

            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword
        ]);

        /*
        |--------------------------------------------------------------------------
        | REDIRECT LOGIN
        |--------------------------------------------------------------------------
        */

        header(
            'Location: ' .
            BASE_URL .
            '/login'
        );

        exit;
    }

    public function logout()
    {
        session_destroy();

        setcookie(
            'remember_user',
            '',
            time() - 3600,
            "/"
        );

        header(
            'Location: ' .
            BASE_URL .
            '/login'
        );

        exit;
    }
}