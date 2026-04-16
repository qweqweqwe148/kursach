<?php
namespace Src\Controllers;

use Src\Core\View;
use Src\Models\Ad;
use Src\Models\Breed;
use Src\Models\District;

class HomeController
{
    public function index(): void
    {
        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'breed_id' => (int)($_GET['breed_id'] ?? 0),
            'district_id' => (int)($_GET['district_id'] ?? 0),
            'status' => trim($_GET['status'] ?? ''),
        ];

        View::render('ads/index', [
            'pageTitle' => 'Все объявления',
            'ads' => (new Ad())->latest($filters),
            'breeds' => (new Breed())->all(),
            'districts' => (new District())->all(),
            'filters' => $filters,
        ]);
    }
}
