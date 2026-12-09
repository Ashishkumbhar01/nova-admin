<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, array|callable $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array|callable $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    private function addRoute(string $method, string $path, array|callable $handler, array $middleware): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'middleware' => $middleware
        ];
    }

    public function dispatch(string $method, string $uri): mixed
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        foreach ($this->routes as $route) {
            $pattern = "@^" . preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^/]+)', $route['path']) . "$@D";
            
            if ($route['method'] === $method && preg_match($pattern, $path, $matches)) {
                array_shift($matches);

                // Run middleware
                foreach ($route['middleware'] as $mw) {
                    if (is_callable($mw)) {
                        $proceed = $mw();
                        if ($proceed === false) {
                            return null;
                        }
                    }
                }

                $handler = $route['handler'];
                if (is_array($handler)) {
                    [$controllerClass, $action] = $handler;
                    if (!class_exists($controllerClass)) {
                        throw new \RuntimeException("Controller not found: {$controllerClass}");
                    }
                    $controller = new $controllerClass();
                    return $controller->$action(...$matches);
                }

                return $handler(...$matches);
            }
        }

        http_response_code(404);
        $errorView = __DIR__ . '/../Views/errors/404.php';
        if (file_exists($errorView)) {
            require $errorView;
        } else {
            echo "<h1>404 Not Found</h1>";
        }
        return null;
    }
}
