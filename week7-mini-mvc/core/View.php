
<?php

namespace Core;

class View
{
    public static function render(string $view, array $data = []): void
    {
        $viewPath = __DIR__ . '/../app/Views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            echo "View not found!";
            return;
        }

        extract($data, EXTR_SKIP);

        require $viewPath;
    }
}
