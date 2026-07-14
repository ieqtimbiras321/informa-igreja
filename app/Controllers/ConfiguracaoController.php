<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class ConfiguracaoController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $configuracoes = $this->db->fetchAll(
            'SELECT * FROM configuracoes WHERE igreja_id = ? ORDER BY chave',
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

        $this->render('admin.configuracoes.index', [
            'title' => 'Configurações',
            'configuracoes' => $config,
            'igreja' => $igreja,
        ]);
    }

    public function update(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/configuracoes');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->all();

        foreach ($data as $chave => $valor) {
            if ($chave === '_token') {
                continue;
            }

            $existing = $this->db->fetch(
                'SELECT id FROM configuracoes WHERE igreja_id = ? AND chave = ?',
                [$igrejaId, $chave]
            );

            if ($existing) {
                $this->db->update('configuracoes', ['valor' => $valor], 'id = ?', [$existing['id']]);
            } else {
                $this->db->insert('configuracoes', [
                    'igreja_id' => $igrejaId,
                    'chave' => $chave,
                    'valor' => $valor,
                ]);
            }
        }

        $this->flash('success', 'Configurações salvas com sucesso!');
        $this->redirect('/admin/configuracoes');
    }
}
