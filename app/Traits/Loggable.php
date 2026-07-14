<?php

declare(strict_types=1);

namespace App\Traits;

trait Loggable
{
    public function log(string $action, ?string $details = null, ?int $userId = null): void
    {
        $db = \App\Core\Database::getInstance();

        $db->insert('logs', [
            'acao' => $action,
            'detalhes' => $details,
            'usuario_id' => $userId ?? ($_SESSION['user_id'] ?? null),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
        ]);
    }
}
