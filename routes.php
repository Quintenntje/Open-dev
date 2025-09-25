<?php

//$router->get('/', function() { echo 'Dit is de index vanuit de route'; });
$router->setNamespace('\App\Controllers');
$router->get('/', 'HomeController@index');
$router->get('/series', 'SeriesController@list');
$router->get('/series/(\d+)', 'SeriesController@detail');
$router->get('/series/search', 'SeriesController@search');
