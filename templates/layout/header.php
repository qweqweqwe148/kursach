<?php
use Src\Core\Auth;
use Src\Core\Csrf;
use function Src\Core\e;
use function Src\Core\flash;

$pageTitle = $pageTitle ?? 'Поиск животных';
$flashSuccess = flash('success');
$flashError = flash('error');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <link rel="stylesheet" href="/public/assets/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Поиск животных</a>
        <div class="ms-auto d-flex flex-wrap gap-2">
            <?php if (Auth::check()): ?>
                <a href="/profile" class="btn btn-outline-light btn-sm">Профиль</a>
                <a href="/my-ads" class="btn btn-outline-info btn-sm">Мои объявления</a>
                <a href="/ads/create" class="btn btn-primary btn-sm">+ Объявление</a>
                <?php if (Auth::isAdmin()): ?>
                    <a href="/admin" class="btn btn-warning btn-sm">Админка</a>
                <?php endif; ?>
                <form method="POST" action="/logout" class="d-inline">
                    <?= Csrf::input() ?>
                    <button class="btn btn-danger btn-sm">Выход</button>
                </form>
            <?php else: ?>
                <a href="/login" class="btn btn-outline-light btn-sm">Вход</a>
                <a href="/register" class="btn btn-primary btn-sm">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <?php if ($flashSuccess): ?>
        <div class="alert alert-success"><?= e($flashSuccess) ?></div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="alert alert-danger"><?= e($flashError) ?></div>
    <?php endif; ?>