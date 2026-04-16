<?php
namespace Src\Controllers;

use Src\Core\Auth;
use Src\Core\Csrf;
use Src\Core\View;
use Src\Models\User;
use function Src\Core\flash;
use function Src\Core\redirect;

class AuthController
{
    public function login(): void
    {
        if (Auth::check()) {
            redirect('/profile');
        }

        $error = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verify();
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $user = (new User())->findByEmail($email);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $error = 'Неверный логин или пароль.';
            } else {
                Auth::login($user);
                flash('success', 'Вы вошли в систему.');
                redirect('/profile');
            }
        }

        View::render('auth/login', ['pageTitle' => 'Вход', 'error' => $error]);
    }

    public function register(): void
    {
        if (Auth::check()) {
            redirect('/profile');
        }

        $error = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            Csrf::verify();
            $data = [
                'username' => trim($_POST['username'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'password' => $_POST['password'] ?? '',
                'password_confirm' => $_POST['password_confirm'] ?? '',
            ];
            $userModel = new User();

            if ($data['username'] === '' || $data['email'] === '' || $data['password'] === '') {
                $error = 'Заполни обязательные поля.';
            } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $error = 'Некорректный email.';
            } elseif ($data['password'] !== $data['password_confirm']) {
                $error = 'Пароли не совпадают.';
            } elseif (mb_strlen($data['password']) < 6) {
                $error = 'Пароль минимум 6 символов.';
            } elseif ($userModel->findByEmail($data['email'])) {
                $error = 'Пользователь с таким email уже существует.';
            } else {
                $userModel->create($data);
                flash('success', 'Регистрация успешна. Теперь войди.');
                redirect('/login');
            }
        }

        View::render('auth/register', ['pageTitle' => 'Регистрация', 'error' => $error]);
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'Вы вышли из аккаунта.');
        redirect('/');
    }
}
