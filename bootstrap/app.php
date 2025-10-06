<?php

use Illuminate\Database\Capsule\Manager as Capsule;

$app = new \App\Core\Container();

// autoload configs
foreach (glob(config_path('*.php')) as $file) {
    $name = basename($file, '.php');
    $app->bind("config.$name", require $file);
}

\Carbon\Carbon::setLocale(config('app.locale'));
date_default_timezone_set(config('app.timezone'));

// setup Eloquent
$capsule = new Capsule;

$dbConfig = $app->get('config.database');

foreach ($dbConfig['connections'] as $name => $connection) {
    $capsule->addConnection($connection, $name);
}

$capsule->getDatabaseManager()->setDefaultConnection($dbConfig['default']);

$capsule->setAsGlobal();
$capsule->bootEloquent();

// bind services
$app->bind('db', $capsule);
$app->bind('auth', new \App\Core\Auth());
$app->bind('mailer', new \App\Core\Mailer());
$app->bind('uploader', new \App\Core\Uploader());
$app->bind('session', new \App\Core\Session());
$app->bind('request', new \App\Core\Request());
$app->bind('validator', new \App\Core\Validator());

return $app;
