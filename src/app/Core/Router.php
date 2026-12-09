<?php
// Router: matches the URL to a controller function.

class Router
{
    // All known pages, e.g. $routes['GET']['/gallery'] = ['GalleryController', 'index']
    private $routes = [];

    // Register a page
    public function add($method, $path, $controller, $action)
    {
        $this->routes[$method][$path] = [$controller, $action];
    }

    // Run the page that matches the current request
    public function dispatch()
    {
        // $_SERVER: PHP ARRAY WITH INFO ABOUT THE REQUEST (METHOD, URL...)
        $method = $_SERVER['REQUEST_METHOD'];                       // GET or POST
        // PARSE_URL(..., PHP_URL_PATH): KEEPS ONLY THE PATH ("/reset?token=x" -> "/reset")
        $path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Unknown page -> 404
        // ISSET(): TRUE IF THE VARIABLE / ARRAY KEY EXISTS AND IS NOT NULL
        if (!isset($this->routes[$method][$path])) {
            // HTTP_RESPONSE_CODE(): SETS THE HTTP STATUS (404 = NOT FOUND)
            http_response_code(404);
            View::render('errors/404', ['title' => 'Page not found']);
            return;
        }

        // Every form (POST) must carry a valid CSRF token
        if ($method === 'POST' && !Csrf::check()) {
            http_response_code(403); // 403 = FORBIDDEN
            View::render('errors/403', ['title' => 'Forbidden']);
            return;
        }

        // Create the controller and call the function
        // [$A, $B] = ARRAY: PUTS THE 2 ITEMS OF THE ARRAY INTO 2 VARIABLES
        [$controller, $action] = $this->routes[$method][$path];
        // NEW $CONTROLLER(): CREATES AN OBJECT OF THE CLASS NAMED IN THE VARIABLE
        // ->$ACTION(): CALLS THE METHOD NAMED IN THE VARIABLE
        (new $controller())->$action();
    }
}
