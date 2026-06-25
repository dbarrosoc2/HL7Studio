<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $url, string $action): void
    {
        $this->routes['GET'][$url] = $action;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $uri = rtrim($uri, '/');

        if ($uri === '') {
            $uri = '/';
        }

        if (!isset($this->routes[$method][$uri])) {
            http_response_code(404);
            exit('404');
        }

        [$controller, $function] = explode('@', $this->routes[$method][$uri]);

        $controller = "App\\Controllers\\{$controller}";

        $controller = new $controller();

        $controller->$function();
    }
}