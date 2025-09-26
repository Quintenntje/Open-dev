<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\User;

class AuthController extends BaseController
{
    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            self::redirect('/');
        }
        self::loadView('/login');
    }

    public function loginPost()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = User::findByEmail($email);
        if (!$user || !isset($user->email) || $user->email !== $email) {
            self::loadView('/login', ['error' => 'Invalid email or password']);

            return;
        }

        if (!password_verify($password, $user->password)) {
            self::loadView('/login', ['error' => 'Invalid email or password']);
            return;
        }

        $_SESSION['user'] = $user->id;
        self::redirect('/login');
    }


    public function register(): void
    {
        if (isset($_SESSION['user'])) {
            self::redirect('/');
        }
        self::loadView('/register');
    }

    public function registerPost()
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = User::findByEmail($email);


        if ($user && isset($user->email) && $user->email === $email) {
            self::loadView('/register', ['error' => 'User already exists with this email']);
            return;
        }

        $user = User::create($name, $email, $password);

        $_SESSION['user'] = $user->id;


        self::redirect('/login');
    }

    public function logout()
    {
        unset($_SESSION['user']);
        self::redirect('/login');
    }
}
