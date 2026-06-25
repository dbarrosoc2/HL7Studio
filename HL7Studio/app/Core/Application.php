<?php

namespace App\Core;

class Application
{
    private Router $router;

    public function __construct()
    {
        $this->router = new Router();

        $this->registerRoutes();
    }

    private function registerRoutes(): void
    {
        $this->router->get('/', 'HomeController@index');
    }

    public function run(): void
    {
        $this->router->dispatch();
    }
}