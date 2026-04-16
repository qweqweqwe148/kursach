<?php use Src\Core\Csrf; use function Src\Core\e; use function Src\Core\old; ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h1 class="h3 mb-3">Регистрация</h1>
                <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                <form method="POST">
                    <?= Csrf::input() ?>
                    <div class="mb-3"><label class="form-label">Имя</label><input type="text" name="username" class="form-control" value="<?= old('username') ?>" required></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= old('email') ?>" required></div>
                    <div class="mb-3"><label class="form-label">Телефон</label><input type="text" name="phone" class="form-control" value="<?= old('phone') ?>"></div>
                    <div class="mb-3"><label class="form-label">Пароль</label><input type="password" name="password" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Повтори пароль</label><input type="password" name="password_confirm" class="form-control" required></div>
                    <button class="btn btn-primary w-100">Создать аккаунт</button>
                </form>
            </div>
        </div>
    </div>
</div>
