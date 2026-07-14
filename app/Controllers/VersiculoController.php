<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class VersiculoController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $versiculos = $this->db->fetchAll(
            'SELECT * FROM versiculos WHERE igreja_id = ? ORDER BY livro, capitulo, versiculo',
            [$igrejaId]
        );

        $this->render('admin.versiculos.index', [
            'title' => 'Versículos',
            'versiculos' => $versiculos,
        ]);
    }

    public function create(): void
    {
        $this->render('admin.versiculos.form', [
            'title' => 'Criar Versículo',
            'versiculo' => null,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/versiculos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $errors = $this->validate($data, [
            'livro' => 'required',
            'capitulo' => 'required',
            'versiculo' => 'required',
            'texto' => 'required',
            'referencia' => 'required',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros: ' . implode(', ', $errors));
            $this->redirect('/admin/versiculos/criar');
        }

        $data = $this->only($data, ['livro', 'capitulo', 'versiculo', 'texto', 'referencia', 'categoria', 'status']);
        $data['igreja_id'] = $igrejaId;
        $data['status'] = 'ativo';

        $this->db->insert('versiculos', $data);

        $this->flash('success', 'Versículo criado com sucesso!');
        $this->redirect('/admin/versiculos');
    }

    public function edit(string $id): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $versiculo = $this->db->fetch(
            'SELECT * FROM versiculos WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if (!$versiculo) {
            $this->flash('danger', 'Versículo não encontrado.');
            $this->redirect('/admin/versiculos');
        }

        $this->render('admin.versiculos.form', [
            'title' => 'Editar Versículo',
            'versiculo' => $versiculo,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/versiculos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $data = $this->only($data, ['livro', 'capitulo', 'versiculo', 'texto', 'referencia', 'categoria', 'status']);

        $this->db->update('versiculos', $data, 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Versículo atualizado com sucesso!');
        $this->redirect('/admin/versiculos');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/versiculos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $this->db->delete('versiculos', 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Versículo excluído com sucesso!');
        $this->redirect('/admin/versiculos');
    }
}
