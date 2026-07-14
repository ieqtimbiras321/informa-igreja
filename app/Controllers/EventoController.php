<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class EventoController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $eventos = $this->db->fetchAll(
            'SELECT e.*, c.nome as categoria_nome, c.cor as categoria_cor
             FROM eventos e
             LEFT JOIN categorias c ON e.categoria_id = c.id
             WHERE e.igreja_id = ?
             ORDER BY e.data DESC',
            [$igrejaId]
        );

        $this->render('admin.eventos.index', [
            'title' => 'Eventos',
            'eventos' => $eventos,
        ]);
    }

    public function create(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $categorias = $this->db->fetchAll(
            'SELECT * FROM categorias WHERE igreja_id = ? AND tipo = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'evento', 'ativo']
        );

        $this->render('admin.eventos.form', [
            'title' => 'Criar Evento',
            'evento' => null,
            'categorias' => $categorias,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/eventos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $errors = $this->validate($data, [
            'nome' => 'required|min:3',
            'data' => 'required',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros: ' . implode(', ', $errors));
            $this->redirect('/admin/eventos/criar');
        }

        if (!empty($_FILES['imagem']['name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['imagem'], 'eventos');
            if ($upload) {
                $data['imagem'] = $upload;
            }
        }

        $data = $this->only($data, [
            'nome', 'descricao', 'data', 'hora', 'local', 'imagem', 'responsavel',
            'email_responsavel', 'telefone_responsavel', 'vagas', 'inscricao_necessaria',
            'valor', 'status', 'destaque', 'categoria_id',
        ]);
        $data['igreja_id'] = $igrejaId;
        $data['status'] = $data['status'] ?? 'rascunho';

        $this->db->insert('eventos', $data);

        $this->flash('success', 'Evento criado com sucesso!');
        $this->redirect('/admin/eventos');
    }

    public function edit(string $id): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $evento = $this->db->fetch(
            'SELECT * FROM eventos WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if (!$evento) {
            $this->flash('danger', 'Evento não encontrado.');
            $this->redirect('/admin/eventos');
        }

        $categorias = $this->db->fetchAll(
            'SELECT * FROM categorias WHERE igreja_id = ? AND tipo = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'evento', 'ativo']
        );

        $this->render('admin.eventos.form', [
            'title' => 'Editar Evento',
            'evento' => $evento,
            'categorias' => $categorias,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/eventos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        if (!empty($_FILES['imagem']['name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['imagem'], 'eventos');
            if ($upload) {
                $data['imagem'] = $upload;
            }
        }

        $data = $this->only($data, [
            'nome', 'descricao', 'data', 'hora', 'local', 'imagem', 'responsavel',
            'email_responsavel', 'telefone_responsavel', 'vagas', 'inscricao_necessaria',
            'valor', 'status', 'destaque', 'categoria_id',
        ]);

        $this->db->update('eventos', $data, 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Evento atualizado com sucesso!');
        $this->redirect('/admin/eventos');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/eventos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $this->db->delete('eventos', 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Evento excluído com sucesso!');
        $this->redirect('/admin/eventos');
    }
}
