<?php

declare(strict_types=1);

/** @var \App\Core\Router $router */

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\AvisoController;
use App\Controllers\EventoController;
use App\Controllers\SlideController;
use App\Controllers\PlaylistController;
use App\Controllers\MidiaController;
use App\Controllers\VersiculoController;
use App\Controllers\EscalaController;
use App\Controllers\MinisterioController;
use App\Controllers\NoticiaController;
use App\Controllers\ConfiguracaoController;
use App\Controllers\UsuarioController;
use App\Controllers\CultoController;
use App\Controllers\TVController;
use App\Middleware\AuthMiddleware;

// Rotas públicas
$router->get('/', [HomeController::class, 'index']);
$router->get('/tv', [TVController::class, 'index']);
$router->get('/tv/kiosk', [TVController::class, 'kiosk']);
$router->get('/tv/{id}', [TVController::class, 'screen']);

// Autenticação
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/esqueci-senha', [AuthController::class, 'forgotPasswordForm']);
$router->post('/esqueci-senha', [AuthController::class, 'forgotPassword']);

// Painel administrativo (requer autenticação)
$router->group('/admin', function ($router) {

    $router->get('/', [DashboardController::class, 'index']);
    $router->get('/dashboard', [DashboardController::class, 'index']);

    // Avisos
    $router->get('/avisos', [AvisoController::class, 'index']);
    $router->get('/avisos/criar', [AvisoController::class, 'create']);
    $router->post('/avisos/salvar', [AvisoController::class, 'store']);
    $router->get('/avisos/{id}/editar', [AvisoController::class, 'edit']);
    $router->post('/avisos/{id}/atualizar', [AvisoController::class, 'update']);
    $router->post('/avisos/{id}/excluir', [AvisoController::class, 'destroy']);
    $router->get('/avisos/exportar', [AvisoController::class, 'export']);

    // Eventos
    $router->get('/eventos', [EventoController::class, 'index']);
    $router->get('/eventos/criar', [EventoController::class, 'create']);
    $router->post('/eventos/salvar', [EventoController::class, 'store']);
    $router->get('/eventos/{id}/editar', [EventoController::class, 'edit']);
    $router->post('/eventos/{id}/atualizar', [EventoController::class, 'update']);
    $router->post('/eventos/{id}/excluir', [EventoController::class, 'destroy']);

    // Slides
    $router->get('/slides', [SlideController::class, 'index']);
    $router->get('/slides/criar', [SlideController::class, 'create']);
    $router->post('/slides/salvar', [SlideController::class, 'store']);
    $router->get('/slides/{id}/editar', [SlideController::class, 'edit']);
    $router->post('/slides/{id}/atualizar', [SlideController::class, 'update']);
    $router->post('/slides/{id}/excluir', [SlideController::class, 'destroy']);
    $router->post('/slides/reordenar', [SlideController::class, 'reorder']);

    // Playlists
    $router->get('/playlists', [PlaylistController::class, 'index']);
    $router->get('/playlists/criar', [PlaylistController::class, 'create']);
    $router->post('/playlists/salvar', [PlaylistController::class, 'store']);
    $router->get('/playlists/{id}/editar', [PlaylistController::class, 'edit']);
    $router->post('/playlists/{id}/atualizar', [PlaylistController::class, 'update']);
    $router->post('/playlists/{id}/excluir', [PlaylistController::class, 'destroy']);

    // Mídias
    $router->get('/midias', [MidiaController::class, 'index']);
    $router->post('/midias/upload', [MidiaController::class, 'upload']);
    $router->post('/midias/upload-ajax', [MidiaController::class, 'uploadAjax']);
    $router->post('/midias/{id}/excluir', [MidiaController::class, 'destroy']);

    // Versículos
    $router->get('/versiculos', [VersiculoController::class, 'index']);
    $router->get('/versiculos/criar', [VersiculoController::class, 'create']);
    $router->post('/versiculos/salvar', [VersiculoController::class, 'store']);
    $router->get('/versiculos/{id}/editar', [VersiculoController::class, 'edit']);
    $router->post('/versiculos/{id}/atualizar', [VersiculoController::class, 'update']);
    $router->post('/versiculos/{id}/excluir', [VersiculoController::class, 'destroy']);

    // Escalas
    $router->get('/escalas', [EscalaController::class, 'index']);
    $router->get('/escalas/criar', [EscalaController::class, 'create']);
    $router->post('/escalas/salvar', [EscalaController::class, 'store']);
    $router->get('/escalas/{id}/editar', [EscalaController::class, 'edit']);
    $router->post('/escalas/{id}/atualizar', [EscalaController::class, 'update']);
    $router->post('/escalas/{id}/excluir', [EscalaController::class, 'destroy']);

    // Ministérios
    $router->get('/ministerios', [MinisterioController::class, 'index']);
    $router->get('/ministerios/criar', [MinisterioController::class, 'create']);
    $router->post('/ministerios/salvar', [MinisterioController::class, 'store']);
    $router->get('/ministerios/{id}/editar', [MinisterioController::class, 'edit']);
    $router->post('/ministerios/{id}/atualizar', [MinisterioController::class, 'update']);
    $router->post('/ministerios/{id}/excluir', [MinisterioController::class, 'destroy']);

    // Notícias
    $router->get('/noticias', [NoticiaController::class, 'index']);
    $router->get('/noticias/criar', [NoticiaController::class, 'create']);
    $router->post('/noticias/salvar', [NoticiaController::class, 'store']);
    $router->get('/noticias/{id}/editar', [NoticiaController::class, 'edit']);
    $router->post('/noticias/{id}/atualizar', [NoticiaController::class, 'update']);
    $router->post('/noticias/{id}/excluir', [NoticiaController::class, 'destroy']);

    // Cultos
    $router->get('/cultos', [CultoController::class, 'index']);
    $router->get('/cultos/criar', [CultoController::class, 'create']);
    $router->post('/cultos/salvar', [CultoController::class, 'store']);
    $router->get('/cultos/{id}/editar', [CultoController::class, 'edit']);
    $router->post('/cultos/{id}/atualizar', [CultoController::class, 'update']);
    $router->post('/cultos/{id}/excluir', [CultoController::class, 'destroy']);

    // Configurações
    $router->get('/configuracoes', [ConfiguracaoController::class, 'index']);
    $router->post('/configuracoes/salvar', [ConfiguracaoController::class, 'update']);

    // Usuários
    $router->get('/usuarios', [UsuarioController::class, 'index']);
    $router->get('/usuarios/criar', [UsuarioController::class, 'create']);
    $router->post('/usuarios/salvar', [UsuarioController::class, 'store']);
    $router->get('/usuarios/{id}/editar', [UsuarioController::class, 'edit']);
    $router->post('/usuarios/{id}/atualizar', [UsuarioController::class, 'update']);
    $router->post('/usuarios/{id}/excluir', [UsuarioController::class, 'destroy']);

}, [AuthMiddleware::class]);
