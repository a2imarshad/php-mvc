<?php

session_start();

$basePath = file_exists(__DIR__.'/../vendor/autoload.php') ? __DIR__.'/..' : __DIR__;

require_once $basePath.'/vendor/autoload.php';

use Core\App;
use Core\Mailer;
use Core\Router;
use Core\Database;
use Core\Uploader;

// Initialize database
Database::init();

// Bind services to App container
App::bind('uploader', fn () => new Uploader());
App::bind('mailer', fn () => new Mailer());

// Initialize router
$router = new Router();

// Load routes
require_once $basePath.'/routes/web.php';

// Resolve route
$router->resolve();

// Clear flash data
unset($_SESSION['errors'], $_SESSION['old']);