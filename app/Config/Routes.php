<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


$routes->post('auth/login', 'Auth::login');

$routes->resource('posts', ['controller' => 'Post']);   
$routes->get('posts/users', 'Post::users');
$routes->get('login', 'PageController::login');
$routes->get('feed',  'PageController::feed');
//83204762 dialog4g 6515