<?php use Src\Core\Csrf; use function Src\Core\e; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm"><div class="card-body p-4">
            <h1 class="h3 mb-3">Смена пароля</h1>
            <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <form method="POST">
                <?= Csrf::input() ?>
                <div class="mb-3"><label class="form-label">Текущий пароль</label><input type="password" name="current_password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Новый пароль</label><input type="password" name="new_password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Повтори новый пароль</label><input type="password" name="new_password_confirm" class="form-control" required></div>
                <button class="btn btn-primary">Обновить пароль</button>
            </form>
        </div></div>
    </div>
</div>
