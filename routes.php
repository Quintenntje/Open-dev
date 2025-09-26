<?php

//$router->get('/', function() { echo 'Dit is de index vanuit de route'; });
$router->setNamespace('\App\Controllers');
$router->get('/', 'HomeController@index');
$router->get('/series', 'SeriesController@list');
$router->get('/series/(\d+)', 'SeriesController@detail');
$router->get('/series/search', 'SeriesController@search');
$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@loginPost');
$router->get('/register', 'AuthController@register');
$router->post('/register', 'AuthController@registerPost');
$router->get('/logout', 'AuthController@logout');
$router->get('/profile', 'ProfileController@profile');