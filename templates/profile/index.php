<?php use Src\Core\Csrf; use function Src\Core\e; ?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <img src="<?= e($user['avatar_url'] ?: 'https://placehold.co/200x200?text=Avatar') ?>" class="rounded-circle mb-3 object-fit-cover" style="width:140px;height:140px;" alt="Avatar">
                <h1 class="h4 mb-1"><?= e($user['username'] ?: 'Пользователь') ?></h1>
                <div class="text-muted mb-1"><?= e($user['email']) ?></div>
                <div class="text-muted"><?= e($user['phone'] ?: 'Телефон не указан') ?></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4"><div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h4 mb-0">Настройки профиля</h2><a href="/profile/change-password" class="btn btn-outline-secondary btn-sm">Сменить пароль</a></div>
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <?= Csrf::input() ?>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Имя</label><input name="username" class="form-control" value="<?= e($user['username'] ?? '') ?>" required></div>
                    <div class="col-md-6"><label class="form-label">Телефон</label><input name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>"></div>
                    <div class="col-12"><label class="form-label">Аватар</label><input type="file" name="avatar" class="form-control"></div>
                </div>
                <button class="btn btn-primary mt-3">Сохранить профиль</button>
            </form>
        </div></div>
        <div class="card border-0 shadow-sm"><div class="card-body p-4">
            <h2 class="h4 mb-3">Мои отклики</h2>
            <?php if ($responses): ?>
                <div class="table-responsive"><table class="table align-middle"><thead><tr><th>ID</th><th>Объявление</th><th>Статус</th><th>Дата</th><th></th></tr></thead><tbody><?php foreach ($responses as $response): ?><tr><td>#<?= (int)$response['response_id'] ?></td><td><?= e($response['title']) ?></td><td><?= e($response['response_status']) ?></td><td><?= e($response['created_at']) ?></td><td><a href="/responses/<?= (int)$response['response_id'] ?>" class="btn btn-outline-primary btn-sm">Детали</a></td></tr><?php endforeach; ?></tbody></table></div>
            <?php else: ?><div class="alert alert-light border mb-0">Пока откликов нет.</div><?php endif; ?>
        </div></div>
    </div>
</div>
