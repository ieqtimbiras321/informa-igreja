<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class MinisterioController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $ministerios = $this->db->fetchAll(
            'SELECT * FROM ministerios WHERE igreja_id = ? ORDER BY nome',
            [$igrejaId]
        );

        $this->render('admin.ministerios.index', [
            'title' => 'Ministérios',
            'ministerios' => $ministerios,
        ]);
    }

    public function create(): void
    {
        $this->render('admin.ministerios.form', [
            'title' => 'Criar Ministério',
            'ministerio' => null,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/ministerios');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $errors = $this->validate($data, [
            'nome' => 'required|min:3',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros: ' . implode(', ', $errors));
            $this->redirect('/admin/ministerios/criar');
        }

        $data = $this->only($data, ['nome', 'descricao', 'icone', 'cor', 'lider', 'telefone_lider', 'email_lider', 'status']);
        $data['igreja_id'] = $igrejaId;
        $data['status'] = 'ativo';

        $this->db->insert('ministerios', $data);

        $this->flash('success', 'Ministério criado com sucesso!');
        $this->redirect('/admin/ministerios');
    }

    public function edit(string $id): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $ministerio = $this->db->fetch(
            'SELECT * FROM ministerios WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if (!$ministerio) {
            $this->flash('danger', 'Ministério não encontrado.');
            $this->redirect('/admin/ministerios');
        }

        $this->render('admin.ministerios.form', [
            'title' => 'Editar Ministério',
            'ministerio' => $ministerio,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/ministerios');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $data = $this->only($data, ['nome', 'descricao', 'icone', 'cor', 'lider', 'telefone_lider', 'email_lider', 'status']);

        $this->db->update('ministerios', $data, 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Ministério atualizado com sucesso!');
        $this->redirect('/admin/ministerios');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/ministerios');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $this->db->delete('ministerios', 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Ministério excluído com sucesso!');
        $this->redirect('/admin/ministerios');
    }
}
