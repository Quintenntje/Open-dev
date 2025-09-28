<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Post;

class ProfileController extends BaseController
{
    public function profile()
    {

        if (!isset($_SESSION['user'])) {

            self::redirect('/login');
            return;

        }

        self::loadView('profile/profile', [
            'user' => $_SESSION['user'],
            'posts' => Post::postsByUser($_SESSION['user']),
            "totalPosts" => Post::countPostsByUser($_SESSION['user']),
        ]);


    }
}
