<?php

namespace App\Controllers;

use App\Models\Post;
use App\Models\Category;

class HomeController extends BaseController
{

    public static function index()
    {
        // Get latest posts (limit to 6 for homepage preview)
        $latestPosts = Post::all();
        if (is_array($latestPosts)) {
            $latestPosts = array_slice($latestPosts, 0, 6);
        }

        // Get categories for stats
        $categories = Category::all();

        self::loadView('/home', [
            'title' => 'Homepage',
            'latestPosts' => $latestPosts,
            'categories' => $categories
        ]);
    }

}