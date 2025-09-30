<?php

//$router->get('/', function() { echo 'Dit is de index vanuit de route'; });
$router->setNamespace('\App\Controllers');
$router->get('/', 'HomeController@index');
$router->get('/posts', 'PostController@list');
$router->get('/post/(\d+)', 'PostController@detail');
$router->get('/search', 'PostController@search');
$router->get('/new', 'PostController@new');
$router->post('/post/create', 'PostController@create');
$router->get('/post/(\d+)/edit', 'PostController@edit');
$router->post('/post/(\d+)/edit', 'PostController@editPost');
$router->get('/post/(\d+)/delete', 'PostController@delete');
$router->post('/post/(\d+)/vote', 'PostController@vote');
$router->post('/comments/create/(\d+)', 'CommentController@create');


$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@loginPost');
$router->get('/register', 'AuthController@register');
$router->post('/register', 'AuthController@registerPost');
$router->get('/logout', 'AuthController@logout');
$router->get('/profile', 'ProfileController@profile');