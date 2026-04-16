<?php
namespace Src\Controllers;

use Src\Core\Auth;
use Src\Core\Csrf;
use Src\Core\View;
use Src\Models\Ad;
use Src\Models\Response;
use function Src\Core\flash;
use function Src\Core\redirect;

class ResponseController
{
    public function create($id): void
    {
        Auth::requireLogin();
        $ad = (new Ad())->find((int)$id);
        if (!$ad) {
            http_response_code(404);
            exit('Объявление не найдено.');
        }
        if ((int)$ad['user_id'] === Auth::id()) {
            exit('Нельзя откликаться на собственное объявление.');
        }
        if ($ad['status'] === 'closed') {
            exit('Объявление закрыто.');
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verify();
            $responseModel = new Response();
            if ($responseModel->recentDuplicate(Auth::id(), (int)$id)) {
                flash('error', 'Ты уже откликался на это объявление недавно.');
            } else {
                $responseModel->create(Auth::id(), (int)$id);
                flash('success', 'Отклик отправлен.');
            }
            redirect('/ads/' . (int)$id);
        }

        View::render('responses/create', ['pageTitle' => 'Отклик на объявление', 'ad' => $ad]);
    }

    public function details($id): void
    {
        Auth::requireLogin();
        $response = (new Response())->findForUser((int)$id, Auth::id());
        if (!$response) {
            http_response_code(404);
            exit('Отклик не найден.');
        }
        View::render('responses/details', ['pageTitle' => 'Детали отклика', 'response' => $response]);
    }
}
