<?php use Src\Core\Csrf; use function Src\Core\e; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Мои объявления</h1>
    <a href="/ads/create" class="btn btn-primary">+ Новое объявление</a>
</div>
<div class="row g-4">
<?php foreach ($ads as $ad): ?>
    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <img src="<?= e($ad['photo_path'] ?: 'https://placehold.co/640x400?text=No+Photo') ?>" class="card-img-top ad-cover" alt="Фото">
            <div class="card-body">
                <h2 class="h5"><?= e($ad['title']) ?></h2>
                <p class="text-muted"><?= e($ad['breed_name']) ?> · <?= e($ad['district_name']) ?></p>
                <p><?= e(mb_strimwidth($ad['description'], 0, 150, '...')) ?></p>
            </div>
            <div class="card-footer bg-white d-flex gap-2 flex-wrap">
                <a href="/ads/<?= (int)$ad['id'] ?>" class="btn btn-outline-primary btn-sm">Открыть</a>
                <a href="/ads/<?= (int)$ad['id'] ?>/edit" class="btn btn-warning btn-sm">Редактировать</a>
                <?php if (($ad['status'] ?? '') !== 'closed'): ?><form method="POST" action="/ads/<?= (int)$ad['id'] ?>/close"><?= Csrf::input() ?><button class="btn btn-outline-danger btn-sm">Закрыть</button></form><?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php if (!$ads): ?><div class="col-12"><div class="alert alert-light border">У тебя пока нет объявлений.</div></div><?php endif; ?>
</div>
