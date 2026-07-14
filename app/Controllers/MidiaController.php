<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

class MidiaController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $tipo = $this->input('tipo');

        $where = 'm.igreja_id = ?';
        $params = [$igrejaId];

        if ($tipo) {
            $where .= ' AND m.tipo = ?';
            $params[] = $tipo;
        }

        $midias = $this->db->fetchAll(
            "SELECT m.*, cm.nome as categoria_nome
             FROM midias m
             LEFT JOIN categorias_midia cm ON m.categoria_midia_id = cm.id
             WHERE {$where}
             ORDER BY m.created_at DESC",
            $params
        );

        $this->render('admin.midias.index', [
            'title' => 'Mídias',
            'midias' => $midias,
            'tipo' => $tipo,
        ]);
    }

    public function upload(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/midias');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        if (empty($_FILES['arquivos']['name'][0])) {
            $this->flash('danger', 'Nenhum arquivo selecionado.');
            $this->redirect('/admin/midias');
        }

        $imageExts = ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp'];
        $videoExts = ['mp4', 'webm'];
        $docExts = ['pdf'];

        $uploaded = 0;
        $errors = 0;
        $totalFiles = count($_FILES['arquivos']['name']);

        for ($i = 0; $i < $totalFiles; $i++) {
            $file = [
                'name' => $_FILES['arquivos']['name'][$i],
                'type' => $_FILES['arquivos']['type'][$i],
                'tmp_name' => $_FILES['arquivos']['tmp_name'][$i],
                'error' => $_FILES['arquivos']['error'][$i],
                'size' => $_FILES['arquivos']['size'][$i],
            ];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors++;
                continue;
            }

            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (in_array($extension, $imageExts)) {
                $tipo = 'imagem';
            } elseif (in_array($extension, $videoExts)) {
                $tipo = 'video';
            } elseif (in_array($extension, $docExts)) {
                $tipo = 'documento';
            } else {
                $errors++;
                continue;
            }

            $upload = \App\Helpers\Upload::upload($file, 'midias');

            if (!$upload) {
                $errors++;
                continue;
            }

            $this->db->insert('midias', [
                'igreja_id' => $igrejaId,
                'nome' => $file['name'],
                'arquivo' => $upload,
                'tipo' => $tipo,
                'mime_type' => $file['type'],
                'tamanho' => $file['size'],
            ]);

            $uploaded++;
        }

        if ($uploaded > 0 && $errors === 0) {
            $this->flash('success', "{$uploaded} arquivo(s) enviado(s) com sucesso!");
        } elseif ($uploaded > 0) {
            $this->flash('warning', "{$uploaded} arquivo(s) enviado(s), {$errors} falha(s).");
        } else {
            $this->flash('danger', 'Erro ao enviar arquivos. Verifique os formatos e tamanhos.');
        }

        $this->redirect('/admin/midias');
    }

    public function uploadAjax(): void
    {
        if (!$this->isPost()) {
            $this->renderJson(['success' => false, 'message' => 'Método não permitido']);
            return;
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        if (empty($_FILES['arquivos']['name'][0])) {
            $this->renderJson(['success' => false, 'message' => 'Nenhum arquivo selecionado']);
            return;
        }

        $imageExts = ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp'];
        $videoExts = ['mp4', 'webm'];
        $docExts = ['pdf'];

        $results = ['uploaded' => 0, 'errors' => 0, 'files' => []];
        $totalFiles = count($_FILES['arquivos']['name']);

        for ($i = 0; $i < $totalFiles; $i++) {
            $file = [
                'name' => $_FILES['arquivos']['name'][$i],
                'type' => $_FILES['arquivos']['type'][$i],
                'tmp_name' => $_FILES['arquivos']['tmp_name'][$i],
                'error' => $_FILES['arquivos']['error'][$i],
                'size' => $_FILES['arquivos']['size'][$i],
            ];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $results['errors']++;
                $results['files'][] = ['name' => $file['name'], 'status' => 'error', 'message' => 'Erro no upload'];
                continue;
            }

            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (in_array($extension, $imageExts)) {
                $tipo = 'imagem';
            } elseif (in_array($extension, $videoExts)) {
                $tipo = 'video';
            } elseif (in_array($extension, $docExts)) {
                $tipo = 'documento';
            } else {
                $results['errors']++;
                $results['files'][] = ['name' => $file['name'], 'status' => 'error', 'message' => 'Formato não permitido'];
                continue;
            }

            $upload = \App\Helpers\Upload::upload($file, 'midias');

            if (!$upload) {
                $results['errors']++;
                $results['files'][] = ['name' => $file['name'], 'status' => 'error', 'message' => 'Erro ao salvar'];
                continue;
            }

            $this->db->insert('midias', [
                'igreja_id' => $igrejaId,
                'nome' => $file['name'],
                'arquivo' => $upload,
                'tipo' => $tipo,
                'mime_type' => $file['type'],
                'tamanho' => $file['size'],
            ]);

            $results['uploaded']++;
            $results['files'][] = ['name' => $file['name'], 'status' => 'success'];
        }

        $results['success'] = $results['uploaded'] > 0;
        $results['message'] = "{$results['uploaded']} arquivo(s) enviado(s), {$results['errors']} falha(s)";

        $this->renderJson($results);
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/midias');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $midia = $this->db->fetch(
            'SELECT * FROM midias WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if ($midia) {
            \App\Helpers\Upload::delete($midia['arquivo']);
            $this->db->delete('midias', 'id = ?', [$id]);
        }

        $this->flash('success', 'Mídia excluída com sucesso!');
        $this->redirect('/admin/midias');
    }
}
