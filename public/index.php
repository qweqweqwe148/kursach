<?php
session_start();

spl_autoload_register(function ($class) {
    $prefixes = [
        'Src\\' => dirname(__DIR__) . '/src/',
        'Config\\' => dirname(__DIR__) . '/config/',
    ];
    foreach ($prefixes as $prefix => $baseDir) {
        if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
            continue;
        }
        $relative = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});

require dirname(__DIR__) . '/src/Core/Helpers.php';

use Src\Core\App;
use Src\Controllers\HomeController;
use Src\Controllers\AuthController;
use Src\Controllers\AdController;
use Src\Controllers\ProfileController;
use Src\Controllers\ResponseController;
use Src\Controllers\AdminController;

$app = new App();
$app->get('/', [HomeController::class, 'index']);
$app->get('/login', [AuthController::class, 'login']);
$app->post('/login', [AuthController::class, 'login']);
$app->get('/register', [AuthController::class, 'register']);
$app->post('/register', [AuthController::class, 'register']);
$app->post('/logout', [AuthController::class, 'logout']);
$app->get('/ads/create', [AdController::class, 'create']);
$app->post('/ads/create', [AdController::class, 'create']);
$app->get('/ads/{id}', [AdController::class, 'show']);
$app->get('/ads/{id}/edit', [AdController::class, 'edit']);
$app->post('/ads/{id}/edit', [AdController::class, 'edit']);
$app->post('/ads/{id}/close', [AdController::class, 'close']);
$app->get('/my-ads', [AdController::class, 'myAds']);
$app->get('/profile', [ProfileController::class, 'index']);
$app->post('/profile', [ProfileController::class, 'index']);
$app->get('/profile/change-password', [ProfileController::class, 'changePassword']);
$app->post('/profile/change-password', [ProfileController::class, 'changePassword']);
$app->get('/responses/create/{id}', [ResponseController::class, 'create']);
$app->post('/responses/create/{id}', [ResponseController::class, 'create']);
$app->get('/responses/{id}', [ResponseController::class, 'details']);
$app->get('/admin', [AdminController::class, 'dashboard']);
$app->get('/admin/ads', [AdminController::class, 'ads']);
$app->get('/admin/breeds', [AdminController::class, 'breeds']);
$app->post('/admin/breeds', [AdminController::class, 'breeds']);
$app->get('/admin/districts', [AdminController::class, 'districts']);
$app->post('/admin/districts', [AdminController::class, 'districts']);
$app->get('/admin/responses', [AdminController::class, 'responses']);
$app->get('/admin/seeder', [AdminController::class, 'seeder']);
$app->post('/admin/seeder', [AdminController::class, 'seeder']);
$app->run();
