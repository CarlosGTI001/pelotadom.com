<?php
declare(strict_types=1);

/**
 * Router para el servidor local integrado de PHP:
 *   php -S localhost:8000 router.php
 */
$uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = __DIR__ . $uri;

// Bloquear acceso directo a carpetas internas también en local
if (preg_match('#^/(config|data|includes|views)(/|$)#', $uri)) {
    http_response_code(403);
    exit('403 Forbidden');
}

// Servir archivos estáticos reales directamente
if ($uri !== '/' && is_file($file)) {
    return false;
}

require __DIR__ . '/index.php';
