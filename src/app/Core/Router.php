<?php

class Router
{
    private $routes = [];

    public function add(string $method, string $path, string $controller, string $action)
    {
        $this->routes[$method][$path] = [$controller, $action];
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Page not found']);
            return;
        }

        if ($method === 'POST' && !Csrf::check()) {
            http_response_code(403);
            View::render('errors/403', ['title' => 'Forbidden']);
            return;
        }

        [$controller, $action] = $this->routes[$method][$path];
        (new $controller())->$action();
    }
}
