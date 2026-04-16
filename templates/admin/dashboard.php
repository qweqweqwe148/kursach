<?php use function Src\Core\e; ?>
<h1 class="h3 mb-4">Админка</h1>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Пользователи</div><div class="display-6"><?= (int)$stats['users'] ?></div></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Объявления</div><div class="display-6"><?= (int)$stats['ads'] ?></div></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Пропало</div><div class="display-6 text-danger"><?= (int)$stats['lost'] ?></div></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Найдено</div><div class="display-6 text-success"><?= (int)$stats['found'] ?></div></div></div></div>
</div>
<div class="d-flex gap-2 flex-wrap mb-4"><a href="/admin/ads" class="btn btn-outline-dark">Объявления</a><a href="/admin/breeds" class="btn btn-outline-dark">Породы</a><a href="/admin/districts" class="btn btn-outline-dark">Районы</a><a href="/admin/responses" class="btn btn-outline-dark">Отклики</a><a href="/admin/seeder" class="btn btn-outline-dark">Seeder</a></div>
<div class="card border-0 shadow-sm"><div class="card-body"><h2 class="h5">Последние объявления</h2><div class="table-responsive"><table class="table align-middle"><thead><tr><th>ID</th><th>Заголовок</th><th>Пользователь</th><th>Статус</th><th>Дата</th><th></th></tr></thead><tbody><?php foreach ($recentAds as $row): ?><tr><td><?= (int)$row['id'] ?></td><td><?= e($row['title']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['status']) ?></td><td><?= e($row['created_at']) ?></td><td><a href="/ads/<?= (int)$row['id'] ?>" class="btn btn-outline-primary btn-sm">Открыть</a></td></tr><?php endforeach; ?></tbody></table></div></div></div>
