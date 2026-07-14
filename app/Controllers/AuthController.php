<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Security;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view->noLayout();
        $this->render('auth.login');
    }

    public function login(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/login');
        }

        $token = $this->input('_token');
        if (!$this->verifyCsrfToken($token)) {
            $this->flash('danger', 'Token de segurança inválido.');
            $this->redirect('/login');
        }

        $email = $this->input('email');
        $senha = $this->input('senha');

        if (!$email || !$senha) {
            $this->flash('danger', 'Preencha todos os campos.');
            $this->redirect('/login');
        }

        $user = $this->db->fetch(
            'SELECT * FROM usuarios WHERE email = ? AND status = ?',
            [$email, 'ativo']
        );

        if (!$user || !Security::verifyPassword($senha, $user['senha'])) {
            $this->flash('danger', 'E-mail ou senha incorretos.');
            $this->redirect('/login');
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user;

        $this->db->query(
            'UPDATE usuarios SET ultimo_acesso = NOW() WHERE id = ?',
            [$user['id']]
        );

        $this->flash('success', 'Bem-vindo, ' . $user['nome'] . '!');
        $this->redirect('/admin');
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/login');
    }

    public function forgotPasswordForm(): void
    {
        $this->view->noLayout();
        $this->render('auth.forgot');
    }

    public function forgotPassword(): void
    {
        $email = $this->input('email');

        $user = $this->db->fetch(
            'SELECT id FROM usuarios WHERE email = ? AND status = ?',
            [$email, 'ativo']
        );

        $this->flash('success', 'Se o e-mail estiver cadastrado, você receberá as instruções de recuperação.');
        $this->redirect('/login');
    }
}
