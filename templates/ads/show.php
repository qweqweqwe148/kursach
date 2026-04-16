<?php

use Src\Core\Auth;
use Src\Core\Csrf;
use function Src\Core\e;

$canManage = Auth::check() && (Auth::isAdmin() || (int)$ad['user_id'] === (int)Auth::id());

$photoPath = $ad['photo_path'] ?? '';
if ($photoPath && str_starts_with($photoPath, '/uploads/')) {
    $photoPath = '/public' . $photoPath;
}
if ($photoPath === '') {
    $photoPath = 'https://placehold.co/900x600?text=No+Photo';
}
?>
<div class="row g-4">
    <div class="col-lg-6">
        <img src="<?= e($photoPath) ?>" class="img-fluid rounded-4 shadow-sm w-100" alt="Фото">
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h1 class="h2 mb-3"><?= e($ad['title']) ?></h1>
                <p><strong>Статус:</strong> <?= e($ad['status']) ?></p>
                <p><strong>Кличка:</strong> <?= e($ad['pet_name'] ?: 'Не указана') ?></p>
                <p><strong>Порода:</strong> <?= e($ad['breed_name']) ?></p>
                <p><strong>Район:</strong> <?= e($ad['district_name']) ?></p>
                <p><strong>Адрес:</strong> <?= e($ad['address'] ?: 'Не указан') ?></p>
                <p><strong>Описание:</strong><br><?= nl2br(e($ad['description'])) ?></p>
                <hr>
                <p class="mb-1"><strong>Контакт:</strong> <?= e($ad['username'] ?: 'Пользователь') ?></p>
                <p class="mb-1"><strong>Телефон:</strong> <?= e($ad['phone'] ?: 'Не указан') ?></p>
                <p class="mb-3"><strong>Email:</strong> <?= e($ad['email']) ?></p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="/" class="btn btn-outline-secondary">Назад</a>

                    <?php if (Auth::check() && (int)$ad['user_id'] !== (int)Auth::id() && $ad['status'] !== 'closed'): ?>
                        <a href="/responses/create/<?= (int)$ad['id'] ?>" class="btn btn-primary">Откликнуться</a>
                    <?php endif; ?>

                    <?php if ($canManage): ?>
                        <a href="/ads/<?= (int)$ad['id'] ?>/edit" class="btn btn-warning">Редактировать</a>
                    <?php endif; ?>

                    <?php if ($canManage && $ad['status'] !== 'closed'): ?>
                        <form method="POST" action="/ads/<?= (int)$ad['id'] ?>/close">
                            <?= Csrf::input() ?>
                            <button class="btn btn-danger" onclick="return confirm('Закрыть объявление?')">Закрыть</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($ad['latitude']) && !empty($ad['longitude'])): ?>
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h2 class="h4 mb-3">Место на карте</h2>
            <div id="map" class="map-box"></div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof L === 'undefined') {
            return;
        }

        const lat = <?= json_encode((float)$ad['latitude']) ?>;
        const lng = <?= json_encode((float)$ad['longitude']) ?>;

        const map = L.map('map').setView([lat, lng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        L.marker([lat, lng]).addTo(map);

        setTimeout(function () {
            map.invalidateSize();
        }, 200);
    });
    </script>
<?php endif; ?>