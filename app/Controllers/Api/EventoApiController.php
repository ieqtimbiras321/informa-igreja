<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;

class EventoApiController extends Controller
{
    public function index(): void
    {
        $igrejaId = $this->input('igreja_id') ?? 1;

        $eventos = $this->db->fetchAll(
            'SELECT e.*, c.nome as categoria_nome, c.cor as categoria_cor
             FROM eventos e
             LEFT JOIN categorias c ON e.categoria_id = c.id
             WHERE e.igreja_id = ? AND e.status = ?
             ORDER BY e.data ASC',
            [$igrejaId, 'publicado']
        );

        $this->renderJson([
            'success' => true,
            'data' => $eventos,
            'total' => count($eventos),
        ]);
    }

    public function show(string $id): void
    {
        $evento = $this->db->fetch(
            'SELECT e.*, c.nome as categoria_nome, c.cor as categoria_cor
             FROM eventos e
             LEFT JOIN categorias c ON e.categoria_id = c.id
             WHERE e.id = ? AND e.status = ?',
            [$id, 'publicado']
        );

        if (!$evento) {
            $this->renderJson(['success' => false, 'message' => 'Evento não encontrado'], 404);
            return;
        }

        $this->renderJson(['success' => true, 'data' => $evento]);
    }
}
