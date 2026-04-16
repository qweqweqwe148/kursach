<?php
namespace Src\Controllers;

use Src\Core\Auth;
use Src\Core\Csrf;
use Src\Core\Upload;
use Src\Core\View;
use Src\Models\Ad;
use Src\Models\Breed;
use Src\Models\District;
use function Src\Core\flash;
use function Src\Core\redirect;

class AdController
{
    public function show($id): void
    {
        $ad = (new Ad())->find((int)$id);
        if (!$ad) {
            http_response_code(404);
            exit('Объявление не найдено.');
        }
        View::render('ads/show', ['pageTitle' => $ad['title'], 'ad' => $ad]);
    }

    public function myAds(): void
    {
        Auth::requireLogin();
        View::render('ads/my_ads', [
            'pageTitle' => 'Мои объявления',
            'ads' => (new Ad())->byUser(Auth::id()),
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        $error = '';
        $breedModel = new Breed();
        $districtModel = new District();

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verify();
            $data = $this->collectForm();
            if ($data['title'] === '' || $data['description'] === '' || $data['breed_id'] <= 0 || $data['district_id'] <= 0) {
                $error = 'Заполни обязательные поля.';
            } else {
                try {
                    $data['user_id'] = Auth::id();
                    $data['photo_path'] = Upload::image($_FILES['photo'] ?? []) ?: null;
                    $id = (new Ad())->create($data);
                    flash('success', 'Объявление создано.');
                    redirect('/ads/' . $id);
                } catch (\Throwable $e) {
                    $error = $e->getMessage();
                }
            }
        }

        View::render('ads/create', [
            'pageTitle' => 'Новое объявление',
            'error' => $error,
            'breeds' => $breedModel->all(),
            'districts' => $districtModel->all(),
        ]);
    }

    public function edit($id): void
    {
        Auth::requireLogin();
        $adModel = new Ad();
        $ad = $adModel->findRaw((int)$id);
        if (!$ad) {
            http_response_code(404);
            exit('Объявление не найдено.');
        }
        if (!Auth::isAdmin() && (int)$ad['user_id'] !== Auth::id()) {
            http_response_code(403);
            exit('Нет доступа.');
        }

        $error = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verify();
            $data = $this->collectForm();
            if ($data['title'] === '' || $data['description'] === '' || $data['breed_id'] <= 0 || $data['district_id'] <= 0) {
                $error = 'Заполни обязательные поля.';
            } else {
                try {
                    $data['photo_path'] = $ad['photo_path'];
                    $newPhoto = Upload::image($_FILES['photo'] ?? []);
                    if ($newPhoto) {
                        $data['photo_path'] = $newPhoto;
                    }
                    $adModel->update((int)$id, $data);
                    flash('success', 'Объявление обновлено.');
                    redirect('/ads/' . (int)$id);
                } catch (\Throwable $e) {
                    $error = $e->getMessage();
                }
            }
        }

        View::render('ads/edit', [
            'pageTitle' => 'Редактирование объявления',
            'error' => $error,
            'ad' => $ad,
            'breeds' => (new Breed())->all(),
            'districts' => (new District())->all(),
        ]);
    }

    public function close($id): void
    {
        Auth::requireLogin();
        Csrf::verify();
        $adModel = new Ad();
        $ad = $adModel->findRaw((int)$id);
        if (!$ad) {
            http_response_code(404);
            exit('Объявление не найдено.');
        }
        if (!Auth::isAdmin() && (int)$ad['user_id'] !== Auth::id()) {
            http_response_code(403);
            exit('Нет доступа.');
        }
        $adModel->close((int)$id);
        flash('success', 'Объявление закрыто.');
        redirect('/my-ads');
    }

    private function collectForm(): array
    {
        $status = $_POST['status'] ?? 'lost';
        if (!in_array($status, ['lost', 'found', 'closed'], true)) {
            $status = 'lost';
        }
        return [
            'title' => trim($_POST['title'] ?? ''),
            'pet_name' => trim($_POST['pet_name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'breed_id' => (int)($_POST['breed_id'] ?? 0),
            'district_id' => (int)($_POST['district_id'] ?? 0),
            'status' => $status,
            'address' => trim($_POST['address'] ?? ''),
            'latitude' => ($_POST['latitude'] ?? '') !== '' ? trim($_POST['latitude']) : null,
            'longitude' => ($_POST['longitude'] ?? '') !== '' ? trim($_POST['longitude']) : null,
        ];
    }
}
