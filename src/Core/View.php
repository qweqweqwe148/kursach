<?php
namespace Src\Core;

class View
{
    public static function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $templateFile = dirname(__DIR__, 2) . '/templates/' . $template . '.php';
        if (!file_exists($templateFile)) {
            http_response_code(500);
            exit('Template not found: ' . $template);
        }
        require dirname(__DIR__, 2) . '/templates/layout/header.php';
        require $templateFile;
        require dirname(__DIR__, 2) . '/templates/layout/footer.php';
    }
}
