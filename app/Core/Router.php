<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<int, array{method:string, regex:string, handler:array, middleware:array}> */
    private array $routes = [];

    public function get(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    private function add(string $method, string $pattern, array $handler, array $middleware): void
    {
        // {id} => entier, {slug} => [a-z0-9-]+, {name:regex} => personnalise
        $regex = preg_replace_callback('/\{(\w+)(?::([^}]+))?\}/', static function (array $m): string {
            $rule = match ($m[1]) {
                'id' => '\d{1,10}',
                'slug' => '[a-z0-9]+(?:-[a-z0-9]+)*',
                default => $m[2] ?? '[^/]+',
            };
            return '(?P<' . $m[1] . '>' . $rule . ')';
        }, $pattern);
        $this->routes[] = [
            'method' => $method,
            'regex' => '#^' . $regex . '$#D',
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method === 'HEAD' ? 'GET' : $request->method;
        $allowed = [];

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $request->path, $m)) {
                continue;
            }
            if ($route['method'] !== $method) {
                $allowed[] = $route['method'];
                continue;
            }
            $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);

            // Protection CSRF automatique sur toute requete POST
            if ($method === 'POST' && !Csrf::verify($request)) {
                View::renderError(419);
                return;
            }
            foreach ($route['middleware'] as $mw) {
                if (!$this->runMiddleware($mw)) {
                    return;
                }
            }
            [$class, $action] = $route['handler'];
            $controller = new $class();
            $controller->$action($request, ...array_values($params));
            return;
        }

        if ($allowed !== []) {
            header('Allow: ' . implode(', ', array_unique($allowed)));
            View::renderError(405);
            return;
        }
        View::renderError(404);
    }

    private function runMiddleware(string $name): bool
    {
        return match (true) {
            $name === 'auth' => Auth::requireLogin(),
            str_starts_with($name, 'role:') => Auth::requireRole(substr($name, 5)),
            default => throw new \LogicException("Middleware inconnu : $name"),
        };
    }
}
