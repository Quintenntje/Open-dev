<?php

namespace App\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use App\Models\PostVote;

class PostController extends BaseController
{
    public static function list(): void
    {

        if (isset($_GET['category'])) {
            $selectedCategory = $_GET['category'];
            $posts = Post::filterOnCategory($selectedCategory);

            if (isset($selectedCategory) && $selectedCategory === '') {
                $posts = Post::all();
            }

            if (!empty($posts) && is_array($posts)) {
                foreach ($posts as $post) {
                    $post->votes = PostVote::totalVotesByPost($post->id) ?? 0;
                    $post->voted = PostVote::votedByUser($post->id, $_SESSION['user'] ?? 0);
                    $post->comments_count = Comment::countCommentsByPost($post->id);
                }
            }

        } else {
            $posts = Post::all();
            $selectedCategory = '';

            if (!empty($posts) && is_array($posts)) {
                foreach ($posts as $post) {
                    $post->votes = PostVote::totalVotesByPost($post->id) ?? 0;
                    $post->comments_count = Comment::countCommentsByPost($post->id);
                    $post->voted = PostVote::votedByUser($post->id, $_SESSION['user'] ?? 0);
                }
            }
        }

        self::loadView('post/list', [
            'list' => $posts,
            'categories' => Category::all(),
            'selectedCategory' => $selectedCategory,
        ]);
    }


    public static function detail($id): void
    {
        $comments = Comment::getCommentsByPost($id);
        $post = Post::find($id);

        self::loadView('post/detail', [
            'post' => $post,
            'comments' => $comments,
            'totalComments' => Comment::countCommentsByPost($id),
        ]);
    }

    public function new(): void
    {
        if (!isset($_SESSION['user'])) {
            self::redirect('/login');
        }

        self::loadView('post/new', [
            'categories' => Category::all(),
        ]);
    }

    public function create(): void
    {

        if (!isset($_SESSION['user'])) {
            self::redirect('/login');
        }

        $data = [
            'name' => $_POST['name'] ?? null,
            'description' => $_POST['description'] ?? null,
            'category_id' => $_POST['category_id'] ?? null,
            'user_id' => $_SESSION['user'] ?? null,
        ];

        if (isset($_FILES['featured_image'])) {
            $tmpName = $_FILES['featured_image']['tmp_name'];
            $fileName = basename($_FILES['featured_image']['name']);
            $uploadDir = __DIR__ . '/../public/uploads/';
            move_uploaded_file($tmpName, $uploadDir . $fileName);
            $data['featured_image'] = $fileName;
        } else {
            $data['featured_image'] = null;
        }


        Post::create($data);

        self::redirect('/profile');

    }

    public function edit($id): void
    {

        $post = Post::find($id);

        self::loadView('post/edit', [
            'post' => $post,
            'categories' => Category::all(),
            'selectedCategory' => $post->category_id,
            'featuredImage' => $post->featured_image,
        ]);
    }

    public function editPost($id): void
    {
        if (!isset($_SESSION['user'])) {
            self::redirect('/login');
        }

        $post = Post::find($id);

        if ($post->user_id !== $_SESSION['user']) {
            self::redirect('/profile');
        }

        $data = [
            'id' => $id,
            'name' => $_POST['name'] ?? null,
            'description' => $_POST['description'] ?? null,
            'category_id' => $_POST['category_id'] ?? null,
            'featured_image' => $_FILES['featured_image']['name'] ?? $post->featured_image,
        ];

        Post::update($data);

        self::redirect('/profile');
    }

    public function delete($id): void
    {

        $post = Post::find($id);

        Post::deleteById($id);

        if (isset($_FILES['featured_image'])) {
            $uploadDir = __DIR__ . '/../public/uploads/';
            unlink($uploadDir . $post->featured_image);
        }

        self::redirect('/profile');
    }

    public static function search(): void
    {
        $name = $_GET['name'] ?? '';
        $posts = Post::search($name);

        if (!empty($posts) && is_array($posts)) {
            foreach ($posts as $post) {
                $post->votes = PostVote::totalVotesByPost($post->id) ?? 0;
                $post->voted = PostVote::votedByUser($post->id, $_SESSION['user'] ?? 0);
                $post->comments_count = Comment::countCommentsByPost($post->id);
            }
        }

        self::loadView('post/search', [
            'search' => $name,
            'posts' => $posts ?? [],


        ]);
    }

    public function vote(): void
    {

        if (!isset($_SESSION['user'])) {
            self::redirect('/login');
        }

        $post_id = $_POST['post_id'];


        if (isset($_POST['upvote'])) {
            $voted = PostVote::votedByUser($post_id, $_SESSION['user']);
            if ($voted) {
                PostVote::updateVote($post_id, $_SESSION['user'], 1);
            } else {
                PostVote::vote($post_id, 1, $_SESSION['user']);
            }

        }

        if (isset($_POST['downvote'])) {
            $voted = PostVote::votedByUser($post_id, $_SESSION['user']);
            if ($voted) {
                PostVote::updateVote($post_id, $_SESSION['user'], -1);
            } else {
                PostVote::vote($post_id, -1, $_SESSION['user']);
            }

        }


        self::redirect('/posts');
    }


}
