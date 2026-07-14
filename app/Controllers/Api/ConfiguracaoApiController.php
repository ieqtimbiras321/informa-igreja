<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;

class ConfiguracaoApiController extends Controller
{
    public function index(): void
    {
        $igrejaId = $this->input('igreja_id') ?? 1;

        $configuracoes = $this->db->fetchAll(
            'SELECT chave, valor FROM configuracoes WHERE igreja_id = ?',
            [$igrejaId]
        );

        $config = [];
        foreach ($configuracoes as $c) {
            $config[$c['chave']] = $c['valor'];
        }

        $igreja = $this->db->fetch(
            'SELECT * FROM igrejas WHERE id = ?',
            [$igrejaId]
        );

        $this->renderJson([
            'success' => true,
            'data' => [
                'igreja' => $igreja,
                'configuracoes' => $config,
            ],
        ]);
    }
}
