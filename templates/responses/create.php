<?php use Src\Core\Csrf; use function Src\Core\e; ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm"><div class="card-body p-4">
            <h1 class="h3 mb-3">Подтверждение отклика</h1>
            <p class="mb-2"><strong>Объявление:</strong> <?= e($ad['title']) ?></p>
            <p class="mb-4"><strong>Автор:</strong> <?= e($ad['username'] ?: 'Пользователь') ?></p>
            <form method="POST" class="d-flex gap-2 flex-wrap">
                <?= Csrf::input() ?>
                <button class="btn btn-primary">Отправить отклик</button>
                <a href="/ads/<?= (int)$ad['id'] ?>" class="btn btn-outline-secondary">Отмена</a>
            </form>
        </div></div>
    </div>
</div>
