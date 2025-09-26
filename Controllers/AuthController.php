<?php

namespace App\Controllers;

use App\Controllers\BaseController;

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
}
