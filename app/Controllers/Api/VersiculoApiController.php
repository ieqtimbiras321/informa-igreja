<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;

class VersiculoApiController extends Controller
{
    public function index(): void
    {
        $igrejaId = $this->input('igreja_id') ?? 1;
        $categoria = $this->input('categoria');

        $where = 'igreja_id = ? AND status = ?';
        $params = [$igrejaId, 'ativo'];

        if ($categoria) {
            $where .= ' AND categoria = ?';
            $params[] = $categoria;
        }

        $versiculos = $this->db->fetchAll(
            "SELECT * FROM versiculos WHERE {$where} ORDER BY livro, capitulo, versiculo",
            $params
        );

        $this->renderJson([
            'success' => true,
            'data' => $versiculos,
            'total' => count($versiculos),
        ]);
    }

    public function random(): void
    {
        $igrejaId = $this->input('igreja_id') ?? 1;

        $versiculo = $this->db->fetch(
            'SELECT * FROM versiculos WHERE igreja_id = ? AND status = ? ORDER BY RAND() LIMIT 1',
            [$igrejaId, 'ativo']
        );

        $this->renderJson([
            'success' => true,
            'data' => $versiculo,
        ]);
    }
}
