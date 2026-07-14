<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    private \App\Core\Router $router;

    protected function setUp(): void
    {
        $this->router = new \App\Core\Router();
    }

    public function testAddGetRoute(): void
    {
        $this->router->get('/test', [\App\Controllers\HomeController::class, 'index']);

        $routes = $this->router->getRoutes();

        $this->assertCount(1, $routes);
        $this->assertEquals('GET', $routes[0]['method']);
        $this->assertEquals('/test', $routes[0]['path']);
    }

    public function testAddPostRoute(): void
    {
        $this->router->post('/submit', [\App\Controllers\AuthController::class, 'login']);

        $routes = $this->router->getRoutes();

        $this->assertCount(1, $routes);
        $this->assertEquals('POST', $routes[0]['method']);
    }

    public function testGroupRoutes(): void
    {
        $this->router->group('/admin', function ($router) {
            $router->get('/', [\App\Controllers\DashboardController::class, 'index']);
            $router->get('/users', [\App\Controllers\UsuarioController::class, 'index']);
        });

        $routes = $this->router->getRoutes();

        $this->assertCount(2, $routes);
        $this->assertEquals('/admin/', $routes[0]['path']);
        $this->assertEquals('/admin/users', $routes[1]['path']);
    }

    public function testRouteParameters(): void
    {
        $this->router->get('/users/{id}', [\App\Controllers\UsuarioController::class, 'edit']);

        $routes = $this->router->getRoutes();

        $this->assertStringContainsString('{id}', $routes[0]['path']);
    }

    public function testMiddleware(): void
    {
        $this->router->get('/admin', [\App\Controllers\DashboardController::class, 'index'], [\App\Middleware\AuthMiddleware::class]);

        $routes = $this->router->getRoutes();

        $this->assertContains(\App\Middleware\AuthMiddleware::class, $routes[0]['middleware']);
    }
}
