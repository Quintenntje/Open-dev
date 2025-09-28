<?php

namespace App\Controllers;


use App\Models\Post;
use App\Models\Category;

class PostController extends BaseController
{
    public static function list(): void
    {
        $list = Post::all();


        self::loadView('post/list', [
            'list' => $list,
            'categories' => Category::all(),
        ]);
    }


    public static function detail($id): void
    {
        $post = Post::find($id);

        self::loadView('post/detail', [
            'post' => $post,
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

    public static function filterOnCategory($category): void
    {
        $post = Post::filterOnCategory($category);
    }
}
