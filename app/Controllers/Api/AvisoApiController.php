<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;

class AvisoApiController extends Controller
{
    public function index(): void
    {
        $igrejaId = $this->input('igreja_id') ?? 1;

        $avisos = $this->db->fetchAll(
            'SELECT a.*, c.nome as categoria_nome, c.cor as categoria_cor
             FROM avisos a
             LEFT JOIN categorias c ON a.categoria_id = c.id
             WHERE a.igreja_id = ? AND a.status = ?
             AND (a.data_inicio IS NULL OR a.data_inicio <= CURDATE())
             AND (a.data_fim IS NULL OR a.data_fim >= CURDATE())
             ORDER BY a.prioridade DESC, a.created_at DESC',
            [$igrejaId, 'publicado']
        );

        $this->renderJson([
            'success' => true,
            'data' => $avisos,
            'total' => count($avisos),
        ]);
    }

    public function show(string $id): void
    {
        $aviso = $this->db->fetch(
            'SELECT a.*, c.nome as categoria_nome, c.cor as categoria_cor
             FROM avisos a
             LEFT JOIN categorias c ON a.categoria_id = c.id
             WHERE a.id = ? AND a.status = ?',
            [$id, 'publicado']
        );

        if (!$aviso) {
            $this->renderJson(['success' => false, 'message' => 'Aviso não encontrado'], 404);
            return;
        }

        $this->renderJson(['success' => true, 'data' => $aviso]);
    }
}
