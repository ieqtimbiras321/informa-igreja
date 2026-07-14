<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class AvisoController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $page = (int) ($this->input('page') ?? 1);
        $perPage = 12;
        $offset = ($page - 1) * $perPage;

        $totalResult = $this->db->fetch(
            'SELECT COUNT(*) as total FROM avisos a WHERE a.igreja_id = ?',
            [$igrejaId]
        );
        $total = $totalResult->total ?? 0;
        $totalPages = ceil($total / $perPage);

        $data = $this->db->fetchAll(
            'SELECT a.*, c.nome as categoria_nome, c.cor as categoria_cor
             FROM avisos a
             LEFT JOIN categorias c ON a.categoria_id = c.id
             WHERE a.igreja_id = ?
             ORDER BY a.created_at DESC
             LIMIT ? OFFSET ?',
            [$igrejaId, $perPage, $offset]
        );

        $this->render('admin.avisos.index', [
            'title' => 'Avisos',
            'avisos' => $data,
            'total' => $total,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function create(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $categorias = $this->db->fetchAll(
            'SELECT * FROM categorias WHERE igreja_id = ? AND tipo = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'aviso', 'ativo']
        );

        $this->render('admin.avisos.form', [
            'title' => 'Criar Aviso',
            'aviso' => null,
            'categorias' => $categorias,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/avisos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $errors = $this->validate($data, [
            'titulo' => 'required|min:3',
            'descricao' => 'required',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros: ' . implode(', ', $errors));
            $this->redirect('/admin/avisos/criar');
        }

        if (!empty($_FILES['imagem']['name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['imagem'], 'avisos');
            if ($upload) {
                $data['imagem'] = $upload;
            }
        }

        $data = $this->only($data, [
            'titulo', 'descricao', 'imagem', 'video', 'prioridade', 'status',
            'data_inicio', 'data_fim', 'agendado', 'exibir_na_tv', 'categoria_id',
        ]);
        $data['igreja_id'] = $igrejaId;
        $data['status'] = $data['status'] ?? 'rascunho';

        $this->db->insert('avisos', $data);

        $this->flash('success', 'Aviso criado com sucesso!');
        $this->redirect('/admin/avisos');
    }

    public function edit(string $id): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $aviso = $this->db->fetch(
            'SELECT * FROM avisos WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if (!$aviso) {
            $this->flash('danger', 'Aviso não encontrado.');
            $this->redirect('/admin/avisos');
        }

        $categorias = $this->db->fetchAll(
            'SELECT * FROM categorias WHERE igreja_id = ? AND tipo = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'aviso', 'ativo']
        );

        $this->render('admin.avisos.form', [
            'title' => 'Editar Aviso',
            'aviso' => $aviso,
            'categorias' => $categorias,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/avisos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        if (!empty($_FILES['imagem']['name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['imagem'], 'avisos');
            if ($upload) {
                $data['imagem'] = $upload;
            }
        }

        $data = $this->only($data, [
            'titulo', 'descricao', 'imagem', 'video', 'prioridade', 'status',
            'data_inicio', 'data_fim', 'agendado', 'exibir_na_tv', 'categoria_id',
        ]);

        $this->db->update('avisos', $data, 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Aviso atualizado com sucesso!');
        $this->redirect('/admin/avisos');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/avisos');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $this->db->delete('avisos', 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Aviso excluído com sucesso!');
        $this->redirect('/admin/avisos');
    }

    public function export(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $format = $this->input('format') ?? 'csv';

        $data = $this->db->fetchAll(
            'SELECT a.titulo, a.descricao, a.prioridade, a.status, c.nome as categoria,
                    a.data_inicio, a.data_fim, a.created_at
             FROM avisos a
             LEFT JOIN categorias c ON a.categoria_id = c.id
             WHERE a.igreja_id = ?
             ORDER BY a.created_at DESC',
            [$igrejaId]
        );

        $export = new \App\Services\ExportService();
        $filename = 'avisos_' . date('Y-m-d');

        $headers = ['Título', 'Descrição', 'Prioridade', 'Status', 'Categoria', 'Data Início', 'Data Fim', 'Criado em'];

        if ($format === 'excel') {
            $export->exportExcel($data, $filename, $headers);
        } else {
            $export->exportCsv($data, $filename, $headers);
        }
    }
}
