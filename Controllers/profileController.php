<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Post;
use App\Models\Comment;
use App\Models\PostVote;

class ProfileController extends BaseController
{
    public function profile()
    {

        if (!isset($_SESSION['user'])) {

            self::redirect('/login');
            return;

        }

        $posts = Post::postsByUser($_SESSION['user']);

        if (!empty($posts) && is_array($posts)) {
            foreach ($posts as $post) {
                $post->comments_count = Comment::countCommentsByPost($post->id);
                $post->votes = PostVote::totalVotesByPost($post->id);
            }
        }

        self::loadView('profile/profile', [
            'user' => $_SESSION['user'],
            'posts' => $posts,
            "totalPosts" => Post::countPostsByUser($_SESSION['user']),
            "totalComments" => Comment::countCommentsByUser($_SESSION['user']),
            "totalVotes" => PostVote::totalVotesByUser($_SESSION['user']),

        ]);


    }
}
