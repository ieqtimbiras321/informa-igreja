<?php

declare(strict_types=1);

namespace App\Core;

class App
{
    private Router $router;

    public function __construct()
    {
        session_start();

        $config = require ROOT_PATH . '/config/app.php';
        date_default_timezone_set($config['timezone']);

        $this->router = new Router();
        $this->loadRoutes();
    }

    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $url = $_SERVER['REQUEST_URI'];

        $this->router->dispatch($method, $url);
    }

    private function loadRoutes(): void
    {
        $router = $this->router;
        require ROOT_PATH . '/routes/web.php';
        require ROOT_PATH . '/routes/api.php';
    }

    public function getRouter(): Router
    {
        return $this->router;
    }
}
