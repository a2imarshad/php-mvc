<?php

use App\Controllers\UserController;
use App\Controllers\AuthController;

// Home routes
$router->get('/', [AuthController::class, 'index'], ['guest']);
$router->get('/login', [AuthController::class, 'login'], ['guest']);
$router->post('/login', [AuthController::class, 'index'], ['guest']);

// Auth routes
// $router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
// $router->post('/login', [AuthController::class, 'login'], ['guest']);
// $router->post('/logout', [AuthController::class, 'logout'], ['auth']);

// User routes
$router->get('/users', [UserController::class, 'index'], ['auth']);
$router->get('/users/{id}', [UserController::class, 'show'], ['auth']);
$router->get('/users/create', [UserController::class, 'create'], ['auth']);
$router->post('/users', [UserController::class, 'store'], ['auth']);
$router->get('/users/{id}/edit', [UserController::class, 'edit'], ['auth']);
$router->post('/users/{id}', [UserController::class, 'update'], ['auth']);
$router->post('/users/{id}/delete', [UserController::class, 'delete'], ['auth']);