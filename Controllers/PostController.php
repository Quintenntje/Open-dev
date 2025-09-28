<?php

namespace App\Controllers;


use App\Models\Post;
use App\Models\Category;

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
        } else {
            $posts = Post::all();
            $selectedCategory = '';
        }

        self::loadView('post/list', [
            'list' => $posts,
            'categories' => Category::all(),
            'selectedCategory' => $selectedCategory,
        ]);
    }


    public static function detail($id): void
    {
        $post = Post::find($id);

        self::loadView('post/detail', [
            'post' => $post,
        ]);
    }

    public static function new(): void
    {

        if (!isset($_SESSION['user'])) {
            self::redirect('/login');
        }

        self::loadView('post/new', [
            'categories' => Category::all(),
        ]);
    }

    public static function search(): void
    {
        $name = $_GET['name'] ?? '';
        $posts = Post::search($name);

        self::loadView('post/search', [
            'search' => $name,
            'posts' => $posts ?? [],
        ]);
    }


}
