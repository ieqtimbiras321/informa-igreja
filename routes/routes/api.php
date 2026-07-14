<?php

declare(strict_types=1);

/** @var \App\Core\Router $router */

use App\Controllers\Api\AvisoApiController;
use App\Controllers\Api\EventoApiController;
use App\Controllers\Api\SlideApiController;
use App\Controllers\Api\VersiculoApiController;
use App\Controllers\Api\ConfiguracaoApiController;
use App\Controllers\Api\TVApiController;
use App\Middleware\ApiMiddleware;

// API REST - Rotas públicas (leitura básica)
$router->group('/api', function ($router) {

    $router->get('/avisos', [AvisoApiController::class, 'index']);
    $router->get('/avisos/{id}', [AvisoApiController::class, 'show']);

    $router->get('/eventos', [EventoApiController::class, 'index']);
    $router->get('/eventos/{id}', [EventoApiController::class, 'show']);

    $router->get('/slides', [SlideApiController::class, 'index']);
    $router->get('/slides/{id}', [SlideApiController::class, 'show']);

    $router->get('/versiculos', [VersiculoApiController::class, 'index']);
    $router->get('/versiculos/aleatorio', [VersiculoApiController::class, 'random']);

    $router->get('/configuracoes', [ConfiguracaoApiController::class, 'index']);

    // TV API (pública para monitores)
    $router->get('/tv/heartbeat', [TVApiController::class, 'heartbeat']);
    $router->get('/tv/status', [TVApiController::class, 'status']);

});

// API REST - Rotas protegidas (requer autenticação)
$router->group('/api/v1', function ($router) {

    $router->get('/avisos', [AvisoApiController::class, 'index'], [ApiMiddleware::class]);
    $router->get('/avisos/{id}', [AvisoApiController::class, 'show'], [ApiMiddleware::class]);

    $router->get('/eventos', [EventoApiController::class, 'index'], [ApiMiddleware::class]);
    $router->get('/eventos/{id}', [EventoApiController::class, 'show'], [ApiMiddleware::class]);

    $router->get('/slides', [SlideApiController::class, 'index'], [ApiMiddleware::class]);
    $router->get('/slides/{id}', [SlideApiController::class, 'show'], [ApiMiddleware::class]);

    $router->get('/versiculos', [VersiculoApiController::class, 'index'], [ApiMiddleware::class]);
    $router->get('/versiculos/aleatorio', [VersiculoApiController::class, 'random'], [ApiMiddleware::class]);

    $router->get('/configuracoes', [ConfiguracaoApiController::class, 'index'], [ApiMiddleware::class]);

}, [ApiMiddleware::class]);
