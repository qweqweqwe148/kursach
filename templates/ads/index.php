<?php use function Src\Core\e; use function Src\Core\selected; ?>
<div class="hero-card mb-4 p-4 p-lg-5 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="h2 mb-2">Объявления о животных</h1>
            <p class="text-muted mb-0">Нормальный список, фильтры, карта и отклики без цирка.</p>
        </div>
        <a href="/ads/create" class="btn btn-primary">Подать объявление</a>
    </div>
</div>
<form method="GET" class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><input name="q" class="form-control" placeholder="Поиск" value="<?= e($filters['q'] ?? '') ?>"></div>
            <div class="col-md-2"><select name="status" class="form-select"><option value="">Любой статус</option><option value="lost" <?= selected($filters['status'] ?? '', 'lost') ?>>Пропало</option><option value="found" <?= selected($filters['status'] ?? '', 'found') ?>>Найдено</option><option value="closed" <?= selected($filters['status'] ?? '', 'closed') ?>>Закрыто</option></select></div>
            <div class="col-md-3"><select name="breed_id" class="form-select"><option value="">Любая порода</option><?php foreach ($breeds as $breed): ?><option value="<?= (int)$breed['id'] ?>" <?= selected($filters['breed_id'] ?? '', $breed['id']) ?>><?= e($breed['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><select name="district_id" class="form-select"><option value="">Любой район</option><?php foreach ($districts as $district): ?><option value="<?= (int)$district['id'] ?>" <?= selected($filters['district_id'] ?? '', $district['id']) ?>><?= e($district['name']) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="mt-3 d-flex gap-2"><button class="btn btn-dark">Фильтровать</button><a href="/" class="btn btn-outline-secondary">Сбросить</a></div>
    </div>
</form>
<div class="row g-4">
<?php foreach ($ads as $ad): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 overflow-hidden">
            <img src="<?= e($ad['photo_path'] ?: 'https://placehold.co/800x500?text=No+Photo') ?>" class="card-img-top ad-cover" alt="Фото">
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <h2 class="h5 mb-2"><?= e($ad['title']) ?></h2>
                    <span class="badge text-bg-dark"><?= e($ad['status']) ?></span>
                </div>
                <p class="text-muted small mb-2"><?= e($ad['breed_name']) ?> · <?= e($ad['district_name']) ?></p>
                <p class="mb-3"><?= e(mb_strimwidth($ad['description'], 0, 130, '...')) ?></p>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <small class="text-muted"><?= e($ad['username'] ?: 'Пользователь') ?></small>
                    <a href="/ads/<?= (int)$ad['id'] ?>" class="btn btn-outline-primary btn-sm">Открыть</a>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php if (!$ads): ?><div class="col-12"><div class="alert alert-light border">Ничего не найдено.</div></div><?php endif; ?>
</div>
