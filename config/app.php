<?php

declare(strict_types=1);

return [
    'name' => 'Informa Igreja',
    'version' => '1.0.0',
    'url' => 'http://localhost/informa-igreja/public',
    'timezone' => 'America/Sao_Paulo',
    'lang' => 'pt_BR',
    'debug' => true,
    'upload_max_size' => 52428800, // 50MB
    'allowed_extensions' => [
        'image' => ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp'],
        'video' => ['mp4', 'webm'],
        'document' => ['pdf'],
    ],
    'pagination' => [
        'per_page' => 12,
    ],
];
