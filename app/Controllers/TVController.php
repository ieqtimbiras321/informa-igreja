<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class TVController extends Controller
{
    public function index(): void
    {
        $this->view->noLayout();
        $this->render('tv.index');
    }

    public function kiosk(): void
    {
        $this->view->noLayout();
        $this->render('tv.kiosk');
    }

    public function screen(string $id): void
    {
        $tela = $this->db->fetch(
            'SELECT t.*, p.nome as playlist_nome
             FROM telas t
             LEFT JOIN playlists p ON t.playlist_id = p.id
             WHERE t.identificador = ? OR t.id = ?',
            [$id, $id]
        );

        $this->view->noLayout();
        $this->render('tv.screen', ['tela' => $tela]);
    }
}
