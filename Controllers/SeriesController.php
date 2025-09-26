<?php

namespace App\Controllers;


use App\Models\Series;
use App\Models\Category;

class SeriesController extends BaseController
{
    public static function list(): void
    {
        $list = Series::all();


        self::loadView('series/list', [
            'list' => $list,
            'categories' => Category::all(),
            'user' => 'Quinten',
        ]);
    }


    public static function detail($id): void
    {
        $series = Series::find($id);

        self::loadView('series/detail', [
            'series' => $series,
        ]);
    }

    public static function search(): void
    {
        $name = $_GET['name'] ?? '';
        $series = Series::search($name);

        self::loadView('series/search', [
            'search' => $name,
            'series' => $series ?? [],
        ]);
    }

    public static function filterOnCategory($category): void
    {
        $series = Series::filterOnCategory($category);
    }
}
