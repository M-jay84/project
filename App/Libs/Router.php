<?php
declare(strict_types=1);

namespace App\Libs;

class Router
{
    public function __construct()
    {
        $url = $this->getUrl();
        $controllerName = empty($url[0]) ? 'Home' : ucfirst(strtolower($url[0]));
        $controllerFile = APPROOT . '/App/Controllers/' . $controllerName . '.php';

        if (!is_file($controllerFile)) {
            $this->notFound();
            return;
        }

        $controllerClass = 'App\\Controllers\\' . $controllerName;
        $controller = new $controllerClass();
        $method = $url[1] ?? 'index';

        if (!method_exists($controller, $method)) {
            $this->notFound();
            return;
        }

        $reflection = new \ReflectionMethod($controller, $method);
        if (!$reflection->isPublic() || $reflection->isStatic() || str_starts_with($method, '__')) {
            $this->notFound();
            return;
        }

        $params = array_values(array_slice($url, 2));
        call_user_func_array([$controller, $method], $params);
    }

    protected function getUrl(): array
    {
        $url = $_GET['url'] ?? '';
        if (!is_string($url) || $url === '') {
            return [];
        }

        $url = filter_var($url, FILTER_SANITIZE_URL);
        return array_values(array_filter(explode('/', trim($url, '/')), 'strlen'));
    }

    protected function notFound(): void
    {
        http_response_code(404);
        echo 'Page not found';
    }
}
