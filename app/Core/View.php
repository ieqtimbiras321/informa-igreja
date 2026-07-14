<?php

declare(strict_types=1);

namespace App\Core;

class View
{
    private array $data = [];
    private string $layout = 'layouts/admin';

    public function render(string $view, array $data = []): void
    {
        $this->data = $data;
        $viewPath = ROOT_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            throw new \RuntimeException("View não encontrada: {$view}");
        }

        $baseUrl = dirname($_SERVER['SCRIPT_NAME']);

        ob_start();
        extract(array_merge(['baseUrl' => $baseUrl], $this->data));
        require $viewPath;
        $content = ob_get_clean();

        if ($this->layout) {
            $layoutPath = ROOT_PATH . '/app/Views/' . str_replace('.', '/', $this->layout) . '.php';
            if (file_exists($layoutPath)) {
                extract(['baseUrl' => $baseUrl]);
                require $layoutPath;
            } else {
                echo $content;
            }
        } else {
            echo $content;
        }
    }

    public function renderPartial(string $view, array $data = []): void
    {
        $viewPath = ROOT_PATH . '/app/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            throw new \RuntimeException("Partial não encontrada: {$view}");
        }

        extract($data);
        require $viewPath;
    }

    public function setLayout(string $layout): void
    {
        $this->layout = $layout;
    }

    public function noLayout(): void
    {
        $this->layout = '';
    }

    public function asset(string $path): string
    {
        return dirname($_SERVER['SCRIPT_NAME']) . '/assets/' . ltrim($path, '/');
    }

    public function url(string $path): string
    {
        return dirname($_SERVER['SCRIPT_NAME']) . '/' . ltrim($path, '/');
    }

    public function csrfField(): string
    {
        $token = $_SESSION['csrf_token'] ?? '';
        return '<input type="hidden" name="_token" value="' . $token . '">';
    }
}
