<?php

// Redirect para public/ - todas as rotas passam pelo public/index.php
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = dirname($_SERVER['SCRIPT_NAME']);

// Remove o basePath da URI para obter o caminho relativo
$relativePath = substr($requestUri, strlen($basePath));
$relativePath = '/' . ltrim($relativePath, '/');

header('Location: public' . $relativePath);
exit;