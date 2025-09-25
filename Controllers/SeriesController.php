<?php

namespace App\Controllers;

use App\Models\Series;

class SeriesController extends BaseController
{
    public static function list()
    {
        $list = Series::all();

        self::loadView('series/list', [
            'list' => $list,
            'user' => 'Quinten',
        ]);
    }


    public static function detail($id)
    {
        $series = Series::find($id);

        self::loadView('series/detail', [
            'series' => $series,
        ]);
    }
}
