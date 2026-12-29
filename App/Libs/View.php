<?php
declare(strict_types=1);

namespace App\Libs;

use RuntimeException;

class View
{
    public static function render(string $name, array $data = [], ?string $layout = 'main'): void
    {
        // Only allow simple relative view names, not filesystem paths.
        if (!preg_match('~^[a-zA-Z0-9_/-]+$~', $name)) {
            throw new RuntimeException('Invalid view name.');
        }

        $viewFile = APPROOT . '/App/Views/' . trim($name, '/') . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException('View not found.');
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        if (!preg_match('~^[a-zA-Z0-9_-]+$~', $layout)) {
            throw new RuntimeException('Invalid layout name.');
        }

        $layoutFile = APPROOT . '/App/Views/Layouts/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            throw new RuntimeException('Layout not found.');
        }

        require $layoutFile;
    }
}
