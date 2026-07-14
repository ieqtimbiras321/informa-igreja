<?php

declare(strict_types=1);

namespace App\Middleware;

class AuthMiddleware
{
    public function handle(): bool
    {
        if (empty($_SESSION['user_id'])) {
            $base = dirname($_SERVER['SCRIPT_NAME']);
            header('Location: ' . $base . '/login');
            exit;
        }

        return true;
    }
}
