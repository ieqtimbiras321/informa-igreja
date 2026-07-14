<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\Security;

class ApiMiddleware
{
    public function handle(): bool
    {
        $token = $this->getTokenFromHeader();

        if (!$token) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Token de autenticação não fornecido']);
            exit;
        }

        $user = $this->validateToken($token);

        if (!$user) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Token inválido ou expirado']);
            exit;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user;

        return true;
    }

    private function getTokenFromHeader(): ?string
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if (preg_match('/Bearer\s+(.+)$/i', $header, $matches)) {
            return $matches[1];
        }

        return $_GET['token'] ?? null;
    }

    private function validateToken(string $token): ?array
    {
        $db = \App\Core\Database::getInstance();

        $user = $db->fetch(
            'SELECT id, nome, email, igreja_id, status
             FROM usuarios
             WHERE api_token = ? AND status = ?',
            [$token, 'ativo']
        );

        return $user ?: null;
    }
}