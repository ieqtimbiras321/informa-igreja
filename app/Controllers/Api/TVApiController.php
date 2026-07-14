<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Services\ScreenMonitor;

class TVApiController extends Controller
{
    public function heartbeat(): void
    {
        $screen = $this->input('screen') ?? 'default';

        $monitor = new ScreenMonitor();
        $monitor->registerAccess($screen);

        $this->renderJson([
            'success' => true,
            'timestamp' => date('Y-m-d H:i:s'),
        ]);
    }

    public function status(): void
    {
        $screen = $this->input('screen') ?? 'default';

        $monitor = new ScreenMonitor();
        $tela = $monitor->getScreen($screen);

        $this->renderJson([
            'success' => true,
            'data' => $tela,
        ]);
    }
}
