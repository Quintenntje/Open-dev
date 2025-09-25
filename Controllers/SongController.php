<?php

namespace App\Controllers;

use App\Models\Song;

class SongController extends BaseController
{
public static function list(){
    $list = Song::all();

    self::loadView('song/list', [
        'list' => $list,
        'user' => 'Quinten',
    ]);
}
}