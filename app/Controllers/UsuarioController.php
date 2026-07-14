<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Security;

class UsuarioController extends Controller
{
    public function index(): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $usuarios = $this->db->fetchAll(
            'SELECT u.*, GROUP_CONCAT(g.nome SEPARATOR ", ") as grupos
             FROM usuarios u
             LEFT JOIN usuario_grupo ug ON u.id = ug.usuario_id
             LEFT JOIN grupos g ON ug.grupo_id = g.id
             WHERE u.igreja_id = ?
             GROUP BY u.id
             ORDER BY u.nome',
            [$igrejaId]
        );

        $this->render('admin.usuarios.index', [
            'title' => 'Usuários',
            'usuarios' => $usuarios,
        ]);
    }

    public function create(): void
    {
        $grupos = $this->db->fetchAll('SELECT * FROM grupos ORDER BY nome');

        $this->render('admin.usuarios.form', [
            'title' => 'Criar Usuário',
            'usuario' => null,
            'grupos' => $grupos,
        ]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/usuarios');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $errors = $this->validate($data, [
            'nome' => 'required|min:3',
            'email' => 'required|email',
            'senha' => 'required|min:6',
        ]);

        if (!empty($errors)) {
            $this->flash('danger', 'Corrija os erros: ' . implode(', ', $errors));
            $this->redirect('/admin/usuarios/criar');
        }

        $exists = $this->db->fetch(
            'SELECT id FROM usuarios WHERE email = ?',
            [$data['email']]
        );

        if ($exists) {
            $this->flash('danger', 'E-mail já cadastrado.');
            $this->redirect('/admin/usuarios/criar');
        }

        $userId = $this->db->insert('usuarios', [
            'igreja_id' => $igrejaId,
            'nome' => $data['nome'],
            'email' => $data['email'],
            'senha' => Security::hashPassword($data['senha']),
            'status' => $data['status'] ?? 'ativo',
        ]);

        if (!empty($data['grupos'])) {
            foreach ($data['grupos'] as $grupoId) {
                $this->db->insert('usuario_grupo', [
                    'usuario_id' => $userId,
                    'grupo_id' => $grupoId,
                ]);
            }
        }

        $this->flash('success', 'Usuário criado com sucesso!');
        $this->redirect('/admin/usuarios');
    }

    public function edit(string $id): void
    {
        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        $usuario = $this->db->fetch(
            'SELECT * FROM usuarios WHERE id = ? AND igreja_id = ?',
            [$id, $igrejaId]
        );

        if (!$usuario) {
            $this->flash('danger', 'Usuário não encontrado.');
            $this->redirect('/admin/usuarios');
        }

        $grupos = $this->db->fetchAll('SELECT * FROM grupos ORDER BY nome');

        $usuarioGrupos = $this->db->fetchAll(
            'SELECT grupo_id FROM usuario_grupo WHERE usuario_id = ?',
            [$id]
        );
        $grupoIds = array_column($usuarioGrupos, 'grupo_id');

        $this->render('admin.usuarios.form', [
            'title' => 'Editar Usuário',
            'usuario' => $usuario,
            'grupos' => $grupos,
            'usuarioGrupos' => $grupoIds,
        ]);
    }

    public function update(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/usuarios');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;
        $data = $this->sanitize($this->all());

        $updateData = [
            'nome' => $data['nome'],
            'email' => $data['email'],
            'status' => $data['status'] ?? 'ativo',
        ];

        if (!empty($data['senha'])) {
            $updateData['senha'] = Security::hashPassword($data['senha']);
        }

        $this->db->update('usuarios', $updateData, 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->db->delete('usuario_grupo', 'usuario_id = ?', [$id]);

        if (!empty($data['grupos'])) {
            foreach ($data['grupos'] as $grupoId) {
                $this->db->insert('usuario_grupo', [
                    'usuario_id' => $id,
                    'grupo_id' => $grupoId,
                ]);
            }
        }

        $this->flash('success', 'Usuário atualizado com sucesso!');
        $this->redirect('/admin/usuarios');
    }

    public function destroy(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('/admin/usuarios');
        }

        $igrejaId = $_SESSION['user']['igreja_id'] ?? 1;

        if ((int)$id === (int)$_SESSION['user_id']) {
            $this->flash('danger', 'Você não pode excluir seu próprio usuário.');
            $this->redirect('/admin/usuarios');
        }

        $this->db->delete('usuario_grupo', 'usuario_id = ?', [$id]);
        $this->db->delete('usuarios', 'id = ? AND igreja_id = ?', [$id, $igrejaId]);

        $this->flash('success', 'Usuário excluído com sucesso!');
        $this->redirect('/admin/usuarios');
    }
}
