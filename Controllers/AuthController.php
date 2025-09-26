<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\User;

class AuthController extends BaseController
{
    public static function login(): void
    {
        self::loadView('/login');
    }

    public static function register(): void
    {
        self::loadView('/register');
    }

    public function registerPost()
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        var_dump($name, $email, $password);

        $user = User::findByEmail($email);


        if ($user && isset($user->email) && $user->email === $email) {
            self::loadView('/register', ['error' => 'User already exists with this email']);
            return;
        }

        $user = User::create($name, $email, $password);

        $_SESSION['user'] = $user;



        self::redirect('/login');
    }
}
