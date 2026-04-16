<?php
namespace Src\Controllers;

use Src\Core\Auth;
use Src\Core\Csrf;
use Src\Core\Upload;
use Src\Core\View;
use Src\Models\Response;
use Src\Models\User;
use function Src\Core\flash;
use function Src\Core\redirect;

class ProfileController
{
    public function index(): void
    {
        Auth::requireLogin();
        $userModel = new User();
        $responseModel = new Response();
        $user = $userModel->find(Auth::id());
        $error = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verify();
            $username = trim($_POST['username'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            if ($username === '') {
                $error = 'Имя не может быть пустым.';
            } else {
                try {
                    $avatar = $user['avatar_url'] ?? null;
                    $newAvatar = Upload::image($_FILES['avatar'] ?? [], 'uploads');
                    if ($newAvatar) {
                        $avatar = $newAvatar;
                    }
                    $userModel->updateProfile(Auth::id(), [
                        'username' => $username,
                        'phone' => $phone,
                        'avatar_url' => $avatar,
                    ]);
                    $freshUser = $userModel->find(Auth::id());
                    Auth::login($freshUser);
                    flash('success', 'Профиль обновлен.');
                    redirect('/profile');
                } catch (\Throwable $e) {
                    $error = $e->getMessage();
                }
            }
        }

        View::render('profile/index', [
            'pageTitle' => 'Профиль',
            'user' => $user,
            'responses' => $responseModel->byUser(Auth::id()),
            'error' => $error,
        ]);
    }

    public function changePassword(): void
    {
        Auth::requireLogin();
        $userModel = new User();
        $user = $userModel->find(Auth::id());
        $error = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verify();
            $current = $_POST['current_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['new_password_confirm'] ?? '';
            if (!password_verify($current, $user['password_hash'])) {
                $error = 'Текущий пароль неверный.';
            } elseif (mb_strlen($new) < 6) {
                $error = 'Новый пароль минимум 6 символов.';
            } elseif ($new !== $confirm) {
                $error = 'Пароли не совпадают.';
            } else {
                $userModel->updatePassword(Auth::id(), $new);
                flash('success', 'Пароль обновлен.');
                redirect('/profile');
            }
        }

        View::render('profile/change_password', [
            'pageTitle' => 'Смена пароля',
            'error' => $error,
        ]);
    }
}
