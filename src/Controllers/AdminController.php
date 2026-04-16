<?php
namespace Src\Controllers;

use Config\Database;
use Src\Core\Auth;
use Src\Core\Csrf;
use Src\Core\View;
use Src\Models\Ad;
use Src\Models\Breed;
use Src\Models\District;
use Src\Models\Response;
use Src\Models\User;
use function Src\Core\flash;
use function Src\Core\redirect;

class AdminController
{
    public function dashboard(): void
    {
        Auth::requireAdmin();
        $adModel = new Ad();
        View::render('admin/dashboard', [
            'pageTitle' => 'Админка',
            'stats' => [
                'users' => (new User())->countAll(),
                'ads' => $adModel->countAll(),
                'lost' => $adModel->countByStatus('lost'),
                'found' => $adModel->countByStatus('found'),
            ],
            'recentAds' => $adModel->recent(),
        ]);
    }

    public function ads(): void
    {
        Auth::requireAdmin();
        View::render('admin/ads', [
            'pageTitle' => 'Все объявления',
            'ads' => (new Ad())->allForAdmin(),
        ]);
    }

    public function breeds(): void
    {
        Auth::requireAdmin();
        $model = new Breed();
        $error = '';
        $success = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verify();
            $name = trim($_POST['name'] ?? '');
            if ($name === '') {
                $error = 'Введите название породы.';
            } elseif ($model->existsByName($name)) {
                $error = 'Такая порода уже есть.';
            } else {
                $model->create($name);
                $success = 'Порода добавлена.';
            }
        }
        View::render('admin/breeds', ['pageTitle' => 'Породы', 'breeds' => $model->all(), 'error' => $error, 'success' => $success]);
    }

    public function districts(): void
    {
        Auth::requireAdmin();
        $model = new District();
        $error = '';
        $success = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verify();
            $name = trim($_POST['name'] ?? '');
            if ($name === '') {
                $error = 'Введите название района.';
            } elseif ($model->existsByName($name)) {
                $error = 'Такой район уже есть.';
            } else {
                $model->create($name);
                $success = 'Район добавлен.';
            }
        }
        View::render('admin/districts', ['pageTitle' => 'Районы', 'districts' => $model->all(), 'error' => $error, 'success' => $success]);
    }

    public function responses(): void
    {
        Auth::requireAdmin();
        View::render('admin/responses', [
            'pageTitle' => 'Отклики',
            'responses' => (new Response())->allForAdmin(),
        ]);
    }

    public function seeder(): void
    {
        Auth::requireAdmin();
        $message = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verify();
            $count = max(1, min(100, (int)($_POST['count'] ?? 10)));
            $db = Database::getConnection();
            $rows = $db->query('SELECT * FROM ads ORDER BY id DESC')->fetchAll();
            if (!$rows) {
                $message = 'Нет объявлений для копирования.';
            } else {
                $inserted = 0;
                $stmt = $db->prepare('INSERT INTO ads (user_id, title, pet_name, description, breed_id, district_id, status, photo_path, address, latitude, longitude, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
                for ($i = 0; $i < $count; $i++) {
                    $t = $rows[array_rand($rows)];
                    $ok = $stmt->execute([
                        $t['user_id'],
                        $t['title'] . ' #' . random_int(1000, 9999),
                        ($t['pet_name'] ?: 'Питомец') . '-' . random_int(10, 99),
                        $t['description'] . ' (тестовая копия)',
                        $t['breed_id'],
                        $t['district_id'],
                        in_array($t['status'], ['lost', 'found'], true) ? $t['status'] : 'lost',
                        $t['photo_path'],
                        $t['address'],
                        $t['latitude'],
                        $t['longitude'],
                    ]);
                    if ($ok) {
                        $inserted++;
                    }
                }
                $message = 'Сгенерировано объявлений: ' . $inserted;
            }
        }
        View::render('admin/seeder', ['pageTitle' => 'Seeder', 'message' => $message]);
    }
}
