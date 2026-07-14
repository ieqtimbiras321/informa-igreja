<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];
    private array $middleware = [];
    private string $prefix = '';

    public function group(string $prefix, callable $callback, array $middleware = []): void
    {
        $previousPrefix = $this->prefix;
        $this->prefix = $previousPrefix . $prefix;

        foreach ($middleware as $mw) {
            $this->middleware[] = $mw;
        }

        $callback($this);

        $this->prefix = $previousPrefix;
        array_pop($this->middleware);
    }

    public function get(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    public function put(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('PUT', $path, $handler, $middleware);
    }

    public function delete(string $path, array $handler, array $middleware = []): void
    {
        $this->addRoute('DELETE', $path, $handler, $middleware);
    }

    private function addRoute(string $method, string $path, array $handler, array $middleware): void
    {
        $fullPath = rtrim($this->prefix . $path, '/') ?: '/';
        $allMiddleware = array_merge($this->middleware, $middleware);

        $this->routes[] = [
            'method' => $method,
            'path' => $fullPath,
            'controller' => $handler[0],
            'action' => $handler[1],
            'middleware' => $allMiddleware,
        ];
    }

    public function dispatch(string $method, string $url): void
    {
        // Usar query parameter 'url' se disponível (do .htaccess)
        if (isset($_GET['url'])) {
            $url = $_GET['url'];
        } else {
            $url = parse_url($url, PHP_URL_PATH);
        }

        // Remover /public/ do início se existir (quando acessa direto)
        $url = preg_replace('#^/[^/]+/public#', '', $url);

        $url = rtrim($url, '/') ?: '/';

        // Garantir que a URL começa com /
        if ($url !== '/' && $url[0] !== '/') {
            $url = '/' . $url;
        }

        foreach ($this->routes as $route) {
            $pattern = $this->buildPattern($route['path']);

            if ($route['method'] === $method && preg_match($pattern, $url, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                foreach ($route['middleware'] as $middlewareClass) {
                    $middleware = new $middlewareClass();
                    $result = $middleware->handle();
                    if ($result !== true) {
                        return;
                    }
                }

                $controllerClass = $route['controller'];
                $action = $route['action'];

                $controller = new $controllerClass();
                call_user_func_array([$controller, $action], $params);
                return;
            }
        }

        http_response_code(404);
        require ROOT_PATH . '/app/Views/errors/404.php';
    }

    private function buildPattern(string $path): string
    {
        $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '/?$#';
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}
