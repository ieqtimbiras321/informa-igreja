<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class EscalaController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $escalas = $this->db->fetchAll(
            'SELECT e.*, m.nome as ministerio_nome, c.nome as culto_nome
             FROM escalas e
             LEFT JOIN ministerios m ON e.ministerio_id = m.id
             LEFT JOIN cultos c ON e.culto_id = c.id
             WHERE e.igreja_id = ?
             ORDER BY e.data DESC',
            [$igrejaId]
        );

        $this->render('admin.escalas.index', [
            'title' => 'Escalas',
            'escalas' => $escalas,
        ]);
    }

    public function create(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $ministerios = $this->db->fetchAll(
            'SELECT * FROM ministerios WHERE igreja_id = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'ativo']
        );

        $cultos = $this->db->fetchAll(
            'SELECT * FROM cultos WHERE igreja_id = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'ativo']
        );

        $this->render('admin.escalas.form', [
            'title' => 'Criar Escala',
            'escala' => null,
            'ministerios' => $ministerios,
            'cultos' => $cultos,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/escalas');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $errors = $this->validate($data, [
            'nome' => 'required|min:3',
            'ministerio_id' => 'required',
            'data' => 'required',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros: ' . implode(', ', $errors));
            $this->redirect('/admin/escalas/criar');
        }

        $data = $this->only($data, ['nome', 'ministerio_id', 'culto_id', 'data', 'hora', 'local', 'observacoes', 'status']);
        $data['igreja_id'] = $igrejaId;
        $data['status'] = 'rascunho';

        $this->db->insert('escalas', $data);

        $this->flash('success', 'Escala criada com sucesso!');
        $this->redirect('/admin/escalas');
    }

    public function edit(string $id): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $escala = $this->db->fetch(
            'SELECT * FROM escalas WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if (!$escala) {
            $this->flash('danger', 'Escala não encontrada.');
            $this->redirect('/admin/escalas');
        }

        $ministerios = $this->db->fetchAll(
            'SELECT * FROM ministerios WHERE igreja_id = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'ativo']
        );

        $cultos = $this->db->fetchAll(
            'SELECT * FROM cultos WHERE igreja_id = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'ativo']
        );

        $membros = $this->db->fetchAll(
            'SELECT * FROM escala_membros WHERE escala_id = ? ORDER BY funcao',
            [$id]
        );

        $this->render('admin.escalas.form', [
            'title' => 'Editar Escala',
            'escala' => $escala,
            'ministerios' => $ministerios,
            'cultos' => $cultos,
            'membros' => $membros,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/escalas');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $data = $this->only($data, ['nome', 'ministerio_id', 'culto_id', 'data', 'hora', 'local', 'observacoes', 'status']);

        $this->db->update('escalas', $data, 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Escala atualizada com sucesso!');
        $this->redirect('/admin/escalas');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/escalas');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $this->db->delete('escala_membros', 'escala_id = ?', [$id]);
        $this->db->delete('escalas', 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Escala excluída com sucesso!');
        $this->redirect('/admin/escalas');
    }
}
