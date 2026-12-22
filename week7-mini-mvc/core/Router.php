<?php

namespace Core;

class Router
{
    protected array $routes = [];

    public function get(string $uri, callable $action): void
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function post(string $uri, callable $action): void
    {
        $this->routes['POST'][$uri] = $action;
    }

    public function dispatch(Request $request): void
    {
        $method = $request->getMethod();
        $uri = $request->getUri();

        $action = $this->routes[$method][$uri] ?? null;

        if ($action) {
            call_user_func($action);
        } else {
            http_response_code(404);
            echo "404 - Page Not Found";
        }
    }
}
