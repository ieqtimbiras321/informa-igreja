<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;

class SlideApiController extends Controller
{
    public function index(): void
    {
        $igrejaId = $this->input('igreja_id') ?? 1;
        $playlistId = $this->input('playlist_id');

        $where = 's.igreja_id = ? AND s.ativo = 1';
        $params = [$igrejaId];

        if ($playlistId) {
            $where .= ' AND s.playlist_id = ?';
            $params[] = $playlistId;
        }

        $where .= ' AND (s.data_inicio IS NULL OR s.data_inicio <= CURDATE())';
        $where .= ' AND (s.data_fim IS NULL OR s.data_fim >= CURDATE())';

        $slides = $this->db->fetchAll(
            "SELECT s.*, v.texto as versiculo_texto, v.referencia as versiculo_referencia
             FROM slides s
             LEFT JOIN versiculos v ON s.versiculo_id = v.id
             WHERE {$where}
             ORDER BY s.ordem ASC",
            $params
        );

        $this->renderJson([
            'success' => true,
            'data' => $slides,
            'total' => count($slides),
        ]);
    }

    public function show(string $id): void
    {
        $slide = $this->db->fetch(
            'SELECT s.*, v.texto as versiculo_texto, v.referencia as versiculo_referencia
             FROM slides s
             LEFT JOIN versiculos v ON s.versiculo_id = v.id
             WHERE s.id = ? AND s.ativo = 1',
            [$id]
        );

        if (!$slide) {
            $this->renderJson(['success' => false, 'message' => 'Slide não encontrado'], 404);
            return;
        }

        $this->renderJson(['success' => true, 'data' => $slide]);
    }
}
