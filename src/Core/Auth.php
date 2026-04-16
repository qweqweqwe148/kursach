<?php
namespace Src\Core;

class Auth
{
    public static function check(): bool
    {
        return !empty($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
    }

    public static function isAdmin(): bool
    {
        return self::check() && (self::user()['role'] ?? '') === 'admin';
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'email' => $user['email'],
            'username' => $user['username'] ?? '',
            'phone' => $user['phone'] ?? '',
            'role' => $user['role'] ?? 'client',
            'avatar_url' => $user['avatar_url'] ?? null,
        ];
        Csrf::refresh();
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        Csrf::refresh();
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('error', 'Сначала войдите в систему.');
            redirect('/login');
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            exit('Доступ запрещен.');
        }
    }
}
