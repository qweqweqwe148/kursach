<?php

use Src\Core\Csrf;
use function Src\Core\e;

$isEdit = !empty($ad);

$latValue = $_POST['latitude'] ?? ($ad['latitude'] ?? '');
$lngValue = $_POST['longitude'] ?? ($ad['longitude'] ?? '');
$addressValue = $_POST['address'] ?? ($ad['address'] ?? '');

$defaultLat = $latValue !== '' ? (float)$latValue : 48.4647;
$defaultLng = $lngValue !== '' ? (float)$lngValue : 35.0462;
?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h1 class="h3 mb-3"><?= $isEdit ? 'Редактировать объявление' : 'Новое объявление' ?></h1>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <?= Csrf::input() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Заголовок</label>
                    <input
                        name="title"
                        class="form-control"
                        required
                        value="<?= e($_POST['title'] ?? ($ad['title'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Кличка</label>
                    <input
                        name="pet_name"
                        class="form-control"
                        value="<?= e($_POST['pet_name'] ?? ($ad['pet_name'] ?? '')) ?>"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Порода</label>
                    <select name="breed_id" class="form-select" required>
                        <option value="">Выбери</option>
                        <?php $selectedBreed = (int)($_POST['breed_id'] ?? ($ad['breed_id'] ?? 0)); ?>
                        <?php foreach ($breeds as $breed): ?>
                            <option value="<?= (int)$breed['id'] ?>" <?= $selectedBreed === (int)$breed['id'] ? 'selected' : '' ?>>
                                <?= e($breed['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Район</label>
                    <select name="district_id" class="form-select" required>
                        <option value="">Выбери</option>
                        <?php $selectedDistrict = (int)($_POST['district_id'] ?? ($ad['district_id'] ?? 0)); ?>
                        <?php foreach ($districts as $district): ?>
                            <option value="<?= (int)$district['id'] ?>" <?= $selectedDistrict === (int)$district['id'] ? 'selected' : '' ?>>
                                <?= e($district['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Статус</label>
                    <select name="status" class="form-select">
                        <?php $selectedStatus = $_POST['status'] ?? ($ad['status'] ?? 'lost'); ?>
                        <?php foreach (['lost' => 'Пропало', 'found' => 'Найдено', 'closed' => 'Закрыто'] as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $selectedStatus === $value ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Описание</label>
                    <textarea name="description" rows="5" class="form-control" required><?= e($_POST['description'] ?? ($ad['description'] ?? '')) ?></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Адрес</label>
                    <input
                        id="address"
                        name="address"
                        class="form-control"
                        value="<?= e($addressValue) ?>"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Широта</label>
                    <input
                        id="latitude"
                        name="latitude"
                        class="form-control"
                        value="<?= e($latValue) ?>"
                        readonly
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Долгота</label>
                    <input
                        id="longitude"
                        name="longitude"
                        class="form-control"
                        value="<?= e($lngValue) ?>"
                        readonly
                    >
                </div>

                <div class="col-12">
                    <label class="form-label">Место на карте</label>
                    <div id="ad-map" style="height: 380px; border-radius: 8px; overflow: hidden;"></div>
                    <div class="form-text">
                        Нажми на карту, чтобы выбрать точку. Координаты подставятся автоматически.
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Фото</label>
                    <input type="file" name="photo" class="form-control" <?= $isEdit ? '' : 'required' ?>>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary"><?= $isEdit ? 'Сохранить' : 'Создать' ?></button>
                <a href="<?= $isEdit ? '/ads/' . (int)$ad['id'] : '/' ?>" class="btn btn-outline-secondary">Отмена</a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const addressInput = document.getElementById('address');
    const mapElement = document.getElementById('ad-map');

    if (!mapElement || typeof L === 'undefined') {
        return;
    }

    const defaultLat = <?= json_encode($defaultLat) ?>;
    const defaultLng = <?= json_encode($defaultLng) ?>;

    const hasCoords = latInput.value !== '' && lngInput.value !== '';

    const map = L.map('ad-map').setView(
        hasCoords ? [parseFloat(latInput.value), parseFloat(lngInput.value)] : [defaultLat, defaultLng],
        hasCoords ? 14 : 12
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    function setMarker(lat, lng, updateMap = true) {
        latInput.value = Number(lat).toFixed(6);
        lngInput.value = Number(lng).toFixed(6);

        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);

            marker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                latInput.value = Number(pos.lat).toFixed(6);
                lngInput.value = Number(pos.lng).toFixed(6);
            });
        }

        if (updateMap) {
            map.setView([lat, lng], 14);
        }
    }

    if (hasCoords) {
        setMarker(parseFloat(latInput.value), parseFloat(lngInput.value), false);
    }

    map.on('click', function (e) {
        setMarker(e.latlng.lat, e.latlng.lng);
    });

    if (addressInput) {
        addressInput.addEventListener('change', function () {
            const query = addressInput.value.trim();
            if (!query) {
                return;
            }

            fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    if (!Array.isArray(data) || !data.length) {
                        return;
                    }

                    const lat = parseFloat(data[0].lat);
                    const lng = parseFloat(data[0].lon);

                    if (isNaN(lat) || isNaN(lng)) {
                        return;
                    }

                    setMarker(lat, lng, true);
                })
                .catch(() => {});
        });
    }

    setTimeout(function () {
        map.invalidateSize();
    }, 200);
});
</script>