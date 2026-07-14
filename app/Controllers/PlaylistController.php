<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class PlaylistController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $playlists = $this->db->fetchAll(
            'SELECT p.*, COUNT(pm.id) as total_midias
             FROM playlists p
             LEFT JOIN playlist_midias pm ON p.id = pm.playlist_id
             WHERE p.igreja_id = ?
             GROUP BY p.id
             ORDER BY p.nome',
            [$igrejaId]
        );

        $this->render('admin.playlists.index', [
            'title' => 'Playlists',
            'playlists' => $playlists,
        ]);
    }

    public function create(): void
    {
        $this->render('admin.playlists.form', [
            'title' => 'Criar Playlist',
            'playlist' => null,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/playlists');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $errors = $this->validate($data, [
            'nome' => 'required|min:3',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros: ' . implode(', ', $errors));
            $this->redirect('/admin/playlists/criar');
        }

        $data = $this->only($data, ['nome', 'descricao', 'tipo', 'loop', 'tempo_slide', 'status']);
        $data['igreja_id'] = $igrejaId;
        $data['status'] = $data['status'] ?? 'ativo';

        $this->db->insert('playlists', $data);

        $this->flash('success', 'Playlist criada com sucesso!');
        $this->redirect('/admin/playlists');
    }

    public function edit(string $id): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $playlist = $this->db->fetch(
            'SELECT * FROM playlists WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if (!$playlist) {
            $this->flash('danger', 'Playlist não encontrada.');
            $this->redirect('/admin/playlists');
        }

        $this->render('admin.playlists.form', [
            'title' => 'Editar Playlist',
            'playlist' => $playlist,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/playlists');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $data = $this->only($data, ['nome', 'descricao', 'tipo', 'loop', 'tempo_slide', 'status']);

        $this->db->update('playlists', $data, 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Playlist atualizada com sucesso!');
        $this->redirect('/admin/playlists');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/playlists');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $this->db->delete('playlist_midias', 'playlist_id = ?', [$id]);
        $this->db->delete('playlists', 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Playlist excluída com sucesso!');
        $this->redirect('/admin/playlists');
    }
}
