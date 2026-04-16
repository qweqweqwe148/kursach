<?php
namespace Src\Core;

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function input(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function verify(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals(self::token(), (string)$token)) {
            http_response_code(403);
            exit('Неверный CSRF-токен.');
        }
    }

    public static function refresh(): void
    {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
}
