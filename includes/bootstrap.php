<?php
declare(strict_types=1);

/**
 * Arranque común de todas las páginas:
 * sesión, configuración, base de datos y funciones auxiliares.
 */

if (session_status() === PHP_SESSION_NONE) {
    $seguro = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $seguro,
    ]);

    session_start();
}

date_default_timezone_set('America/Santo_Domingo');

require_once __DIR__ . '/helpers.php';

/** @var array<string, mixed> $config */
$config = require __DIR__ . '/../config/config.php';

if (!defined('APP_ENV')) {
    define('APP_ENV', (string) ($config['environment'] ?? 'local'));
}
if (!defined('APP_NAME')) {
    define('APP_NAME', 'BookManager');
}

if (APP_ENV === 'local') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

/*
 * Calcula la URL base del proyecto, tanto si está en la raíz del
 * dominio (InfinityFree) como si está en una subcarpeta de XAMPP
 * (ej. http://localhost/bookmanager).
 */
$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$appRoot = realpath(__DIR__ . '/..');

$baseUrl = '';
if ($documentRoot !== false && $appRoot !== false) {
    $documentRoot = str_replace('\\', '/', $documentRoot);
    $appRoot = str_replace('\\', '/', $appRoot);

    if (str_starts_with($appRoot, $documentRoot)) {
        $baseUrl = rtrim(str_replace($documentRoot, '', $appRoot), '/');
    }
}

if (!defined('APP_BASE_URL')) {
    define('APP_BASE_URL', $baseUrl);
}

require_once __DIR__ . '/../config/database.php';

try {
    $db = (new Database($config))->getConnection();
} catch (Throwable $error) {
    http_response_code(500);

    $detalle = APP_ENV === 'local'
        ? e($error->getMessage())
        : 'Revisa las credenciales de config/config.php y que la base de datos esté importada.';

    echo '<!DOCTYPE html><html lang="es"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Error de conexión · BookManager</title>'
        . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">'
        . '</head><body class="bg-light d-flex align-items-center" style="min-height:100vh">'
        . '<div class="container" style="max-width:640px">'
        . '<div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">'
        . '<div class="display-6 text-danger mb-3">&#9888;</div>'
        . '<h1 class="h4 fw-bold">No se pudo conectar con la base de datos</h1>'
        . '<p class="text-secondary mb-3">Verifica que MySQL esté encendido, que la base '
        . '<code>dblibreria</code> exista y que las credenciales sean correctas.</p>'
        . '<div class="alert alert-danger mb-0 small text-break">' . $detalle . '</div>'
        . '</div></div></div></body></html>';

    exit;
}
