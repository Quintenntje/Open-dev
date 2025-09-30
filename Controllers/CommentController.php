<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends BaseController
{
    public function create($id)
    {
        if (!isset($_SESSION['user'])) {
            self::redirect('/login');
            return;
        }

        if (empty($_POST['content'])) {
            self::loadView('post/detail', [
                'post' => Post::find($id),
                'comments' => Comment::getCommentsByPost($id),
                'totalComments' => Comment::countCommentsByPost($id),
                'error' => 'Comment cannot be empty',
            ]);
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
