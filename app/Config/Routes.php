<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('article/(:segment)', 'Home::article/$1');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::createAccount');
$routes->get('logout', 'AuthController::logout');
$routes->get('search', 'Home::search');
$routes->get('profile', 'AuthController::profile', ['filter' => 'auth']);

$routes->get('articles/new', 'ArticleController::createForm', ['filter' => 'auth']);
$routes->post('articles', 'ArticleController::create', ['filter' => 'auth']);
$routes->get('articles/(:num)/edit', 'ArticleController::edit/$1', ['filter' => 'auth']);
$routes->post('articles/(:num)', 'ArticleController::update/$1', ['filter' => 'auth']);
$routes->post('articles/(:num)/delete', 'ArticleController::delete/$1', ['filter' => 'auth']);

$routes->group('api', static function ($routes): void {
    $routes->get('articles', 'Api\ArticleController::index');
    $routes->get('articles/(:num)', 'Api\ArticleController::show/$1');
});

$routes->setAutoRoute(false);
