<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Post;
use App\Models\Comment;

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
            "totalComments" => Comment::countCommentsByUser($_SESSION['user']),
        ]);


    }
}
