<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class CultoController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $diasSemana = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];

        $cultos = $this->db->fetchAll(
            'SELECT * FROM cultos WHERE igreja_id = ? ORDER BY dia_semana, hora_inicio',
            [$igrejaId]
        );

        foreach ($cultos as &$culto) {
            $culto['dia_semana_nome'] = $diasSemana[$culto['dia_semana']] ?? '';
        }

        $this->render('admin.cultos.index', [
            'title' => 'Cultos',
            'cultos' => $cultos,
        ]);
    }

    public function create(): void
    {
        $this->render('admin.cultos.form', [
            'title' => 'Criar Culto',
            'culto' => null,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/cultos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $errors = $this->validate($data, [
            'nome' => 'required|min:3',
            'dia_semana' => 'required',
            'hora_inicio' => 'required',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros: ' . implode(', ', $errors));
            $this->redirect('/admin/cultos/criar');
        }

        $data = $this->only($data, ['nome', 'descricao', 'dia_semana', 'hora_inicio', 'hora_fim', 'local', 'responsavel', 'status']);
        $data['igreja_id'] = $igrejaId;
        $data['status'] = 'ativo';

        $this->db->insert('cultos', $data);

        $this->flash('success', 'Culto criado com sucesso!');
        $this->redirect('/admin/cultos');
    }

    public function edit(string $id): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $culto = $this->db->fetch(
            'SELECT * FROM cultos WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if (!$culto) {
            $this->flash('danger', 'Culto não encontrado.');
            $this->redirect('/admin/cultos');
        }

        $this->render('admin.cultos.form', [
            'title' => 'Editar Culto',
            'culto' => $culto,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/cultos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $data = $this->only($data, ['nome', 'descricao', 'dia_semana', 'hora_inicio', 'hora_fim', 'local', 'responsavel', 'status']);

        $this->db->update('cultos', $data, 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Culto atualizado com sucesso!');
        $this->redirect('/admin/cultos');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/cultos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $this->db->delete('cultos', 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Culto excluído com sucesso!');
        $this->redirect('/admin/cultos');
    }
}
