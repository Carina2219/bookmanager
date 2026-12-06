<?php
declare(strict_types=1);

/**
 * Configuración de BookManager
 * ------------------------------------------------------------
 * El proyecto detecta automáticamente si se ejecuta en local
 * (localhost / 127.0.0.1) o en un servidor remoto.
 *
 * LOCAL (XAMPP):
 *   - Importa database/dblibreria.sql en phpMyAdmin.
 *   - Normalmente el usuario es "root" y la contraseña está vacía.
 *
 * INFINITYFREE:
 *   - Crea la base de datos desde Vista Panel > MySQL Databases.
 *   - Copia el host, nombre de base, usuario y contraseña en el
 *     bloque "remote" de este archivo.
 *   - Importa database/dblibreria_infinityfree.sql en phpMyAdmin.
 *
 * También puedes forzar el entorno con la variable APP_ENV:
 *   APP_ENV=remote
 */

$hostActual = $_SERVER['HTTP_HOST'] ?? 'localhost';
$hostActual = strtolower(explode(':', $hostActual)[0]);

$esLocal = in_array($hostActual, ['localhost', '127.0.0.1', '::1'], true)
    || str_ends_with($hostActual, '.test')
    || str_ends_with($hostActual, '.local');

$entorno = getenv('APP_ENV') ?: ($esLocal ? 'local' : 'remote');

$configuraciones = [
    'local' => [
        'host'     => 'localhost',
        'port'     => 3306,
        'dbname'   => 'dblibreria',
        'user'     => 'root',
        'password' => '',
        'charset'  => 'utf8mb4',
    ],

    'remote' => [
        // ▼▼▼ CAMBIA ESTOS CUATRO VALORES AL PUBLICAR EN INFINITYFREE ▼▼▼
        'host'     => 'sqlXXX.infinityfree.com',   // Ej.: sql123.infinityfree.com
        'port'     => 3306,
        'dbname'   => 'if0_XXXXXXXX_dblibreria',   // Ej.: if0_12345678_dblibreria
        'user'     => 'if0_XXXXXXXX',              // Ej.: if0_12345678
        'password' => 'TU_CONTRASENA_AQUI',        // Contraseña de la base remota
        // ▲▲▲ ▲▲▲
        'charset'  => 'utf8mb4',
    ],
];

$config = $configuraciones[$entorno] ?? $configuraciones['local'];
$config['environment'] = $entorno;

/**
 * Archivo opcional para no subir credenciales a GitHub.
 * Crea config/config.local.php y devuelve un array con los valores
 * que quieras sobrescribir, por ejemplo:
 *
 * return ['host' => 'sql123.infinityfree.com', 'dbname' => '...'];
 */
$archivoLocal = __DIR__ . '/config.local.php';
if (is_file($archivoLocal)) {
    $sobrescritura = require $archivoLocal;
    if (is_array($sobrescritura)) {
        $config = array_merge($config, $sobrescritura);
    }
}

return $config;
