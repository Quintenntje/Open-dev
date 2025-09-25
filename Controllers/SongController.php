<?php

namespace App\Controllers;

class SongController extends BaseController
{
public static function list(){
    self::loadView('song/list');
}
}