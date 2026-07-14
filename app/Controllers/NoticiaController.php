<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class NoticiaController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $noticias = $this->db->fetchAll(
            'SELECT n.*, c.nome as categoria_nome
             FROM noticias n
             LEFT JOIN categorias c ON n.categoria_id = c.id
             WHERE n.igreja_id = ?
             ORDER BY n.created_at DESC',
            [$igrejaId]
        );

        $this->render('admin.noticias.index', [
            'title' => 'Notícias',
            'noticias' => $noticias,
        ]);
    }

    public function create(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $categorias = $this->db->fetchAll(
            'SELECT * FROM categorias WHERE igreja_id = ? AND tipo = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'noticia', 'ativo']
        );

        $this->render('admin.noticias.form', [
            'title' => 'Criar Notícia',
            'noticia' => null,
            'categorias' => $categorias,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/noticias');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $errors = $this->validate($data, [
            'titulo' => 'required|min:3',
            'conteudo' => 'required',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros: ' . implode(', ', $errors));
            $this->redirect('/admin/noticias/criar');
        }

        if (!empty($_FILES['imagem']['name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['imagem'], 'noticias');
            if ($upload) {
                $data['imagem'] = $upload;
            }
        }

        $data = $this->only($data, [
            'titulo', 'resumo', 'conteudo', 'imagem', 'autor', 'fonte',
            'url_original', 'data_publicacao', 'status', 'destaque', 'categoria_id',
        ]);
        $data['igreja_id'] = $igrejaId;
        $data['status'] = $data['status'] ?? 'rascunho';
        $data['data_publicacao'] = $data['data_publicacao'] ?? date('Y-m-d');
        $data['destaque'] = $data['destaque'] ?? 0;

        $this->db->insert('noticias', $data);

        $this->flash('success', 'Notícia criada com sucesso!');
        $this->redirect('/admin/noticias');
    }

    public function edit(string $id): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $noticia = $this->db->fetch(
            'SELECT * FROM noticias WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if (!$noticia) {
            $this->flash('danger', 'Notícia não encontrada.');
            $this->redirect('/admin/noticias');
        }

        $categorias = $this->db->fetchAll(
            'SELECT * FROM categorias WHERE igreja_id = ? AND tipo = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'noticia', 'ativo']
        );

        $this->render('admin.noticias.form', [
            'title' => 'Editar Notícia',
            'noticia' => $noticia,
            'categorias' => $categorias,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/noticias');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        if (!empty($_FILES['imagem']['name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['imagem'], 'noticias');
            if ($upload) {
                $data['imagem'] = $upload;
            }
        }

        $data = $this->only($data, [
            'titulo', 'resumo', 'conteudo', 'imagem', 'autor', 'fonte',
            'url_original', 'data_publicacao', 'status', 'destaque', 'categoria_id',
        ]);

        $this->db->update('noticias', $data, 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Notícia atualizada com sucesso!');
        $this->redirect('/admin/noticias');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/noticias');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $this->db->delete('noticias', 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Notícia excluída com sucesso!');
        $this->redirect('/admin/noticias');
    }
}
