<?php
declare(strict_types=1);

/**
 * EJEMPLO de configuración privada.
 *
 * 1. Copia este archivo como config.local.php.
 * 2. Escribe las credenciales reales de InfinityFree.
 * 3. config.local.php está en .gitignore, así no se sube a GitHub.
 *
 * Los valores de este archivo sobrescriben los de config.php.
 */
return [
    'host'     => 'sql123.infinityfree.com',   // Host de Vista Panel
    'port'     => 3306,
    'dbname'   => 'if0_12345678_dblibreria',   // Nombre de la base remota
    'user'     => 'if0_12345678',              // Usuario de la base remota
    'password' => 'TU_CONTRASENA_AQUI',
    'charset'  => 'utf8mb4',
];
