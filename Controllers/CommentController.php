<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Comment;

class CommentController extends BaseController
{
    public function create($id)
    {
        if (!isset($_SESSION['user'])) {
            self::redirect('/login');
            return;
        }

        Comment::create([
            'post_id' => $id,
            'user_id' => $_SESSION['user'],
            'content' => $_POST['content'],
        ]);

        self::redirect('/post/' . $id);
    }
}
