<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class SlideController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $slides = $this->db->fetchAll(
            'SELECT s.*, p.nome as playlist_nome, t.nome as template_nome
             FROM slides s
             LEFT JOIN playlists p ON s.playlist_id = p.id
             LEFT JOIN templates t ON s.template_id = t.id
             WHERE s.igreja_id = ?
             ORDER BY s.ordem ASC',
            [$igrejaId]
        );

        $this->render('admin.slides.index', [
            'title' => 'Slides',
            'slides' => $slides,
        ]);
    }

    public function create(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $playlists = $this->db->fetchAll(
            'SELECT * FROM playlists WHERE igreja_id = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'ativo']
        );

        $templates = $this->db->fetchAll(
            'SELECT * FROM templates WHERE igreja_id = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'ativo']
        );

        $versiculos = $this->db->fetchAll(
            'SELECT * FROM versiculos WHERE igreja_id = ? AND status = ? ORDER BY referencia',
            [$igrejaId, 'ativo']
        );

        $this->render('admin.slides.form', [
            'title' => 'Criar Slide',
            'slide' => null,
            'playlists' => $playlists,
            'templates' => $templates,
            'versiculos' => $versiculos,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/slides');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        if (!empty($_FILES['imagem']['name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['imagem'], 'slides');
            if ($upload) {
                $data['imagem'] = $upload;
            }
        }

        if (!empty($_FILES['video']['name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['video'], 'slides');
            if ($upload) {
                $data['video'] = $upload;
            }
        }

        $data = $this->only($data, [
            'titulo', 'tipo', 'conteudo', 'imagem', 'video', 'versiculo_id',
            'logo', 'fundo', 'cor_fundo', 'cor_texto', 'fonte_tamanho', 'animacao',
            'transicao', 'tempo_exibicao', 'ordem', 'ativo', 'data_inicio', 'data_fim',
            'hora_inicio', 'hora_fim', 'dias_semana', 'playlist_id', 'template_id',
        ]);
        $data['igreja_id'] = $igrejaId;
        $data['ativo'] = $data['ativo'] ?? 1;

        $this->db->insert('slides', $data);

        $this->flash('success', 'Slide criado com sucesso!');
        $this->redirect('/admin/slides');
    }

    public function edit(string $id): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $slide = $this->db->fetch(
            'SELECT * FROM slides WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if (!$slide) {
            $this->flash('danger', 'Slide não encontrado.');
            $this->redirect('/admin/slides');
        }

        $playlists = $this->db->fetchAll(
            'SELECT * FROM playlists WHERE igreja_id = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'ativo']
        );

        $templates = $this->db->fetchAll(
            'SELECT * FROM templates WHERE igreja_id = ? AND status = ? ORDER BY nome',
            [$igrejaId, 'ativo']
        );

        $versiculos = $this->db->fetchAll(
            'SELECT * FROM versiculos WHERE igreja_id = ? AND status = ? ORDER BY referencia',
            [$igrejaId, 'ativo']
        );

        $this->render('admin.slides.form', [
            'title' => 'Editar Slide',
            'slide' => $slide,
            'playlists' => $playlists,
            'templates' => $templates,
            'versiculos' => $versiculos,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/slides');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        if (!empty($_FILES['imagem']['name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['imagem'], 'slides');
            if ($upload) {
                $data['imagem'] = $upload;
            }
        }

        if (!empty($_FILES['video']['name'])) {
            $upload = \App\Helpers\Upload::upload($_FILES['video'], 'slides');
            if ($upload) {
                $data['video'] = $upload;
            }
        }

        $data = $this->only($data, [
            'titulo', 'tipo', 'conteudo', 'imagem', 'video', 'versiculo_id',
            'logo', 'fundo', 'cor_fundo', 'cor_texto', 'fonte_tamanho', 'animacao',
            'transicao', 'tempo_exibicao', 'ordem', 'ativo', 'data_inicio', 'data_fim',
            'hora_inicio', 'hora_fim', 'dias_semana', 'playlist_id', 'template_id',
        ]);

        $this->db->update('slides', $data, 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Slide atualizado com sucesso!');
        $this->redirect('/admin/slides');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/slides');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $this->db->delete('slides', 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Slide excluído com sucesso!');
        $this->redirect('/admin/slides');
    }

    public function reorder(): void
    {
        if (!$this->isPost()) {
            $this->renderJson(['success' => false]);
            return;
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['order'])) {
            $this->renderJson(['success' => false, 'message' => 'Dados inválidos']);
            return;
        }

        foreach ($data['order'] as $item) {
            $this->db->query(
                'UPDATE slides SET ordem = ? WHERE id = ? AND igreja_id = ?',
                [$item['ordem'], $item['id'], $igrejaId]
            );
        }

        $this->renderJson(['success' => true, 'message' => 'Ordem atualizada com sucesso!']);
    }
}
