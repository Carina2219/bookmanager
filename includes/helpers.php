<?php
declare(strict_types=1);

/**
 * Funciones auxiliares compartidas por las vistas.
 */

/** Escapa texto para mostrarlo de forma segura en HTML. */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Construye una URL absoluta dentro del proyecto. */
function url(string $ruta = ''): string
{
    $ruta = ltrim($ruta, '/');

    if ($ruta === '') {
        return APP_BASE_URL === '' ? '/' : APP_BASE_URL . '/';
    }

    return APP_BASE_URL . '/' . $ruta;
}

/** Construye la URL de un recurso estático. */
function asset(string $ruta): string
{
    return url('assets/' . ltrim($ruta, '/'));
}

/** Redirige y detiene la ejecución. */
function redirect(string $ruta): never
{
    header('Location: ' . url($ruta));
    exit;
}

/** Guarda un mensaje flash para la siguiente petición. */
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flashes'][] = [
        'tipo'     => $tipo,
        'mensaje'  => $mensaje,
    ];
}

/**
 * Devuelve y elimina los mensajes flash pendientes.
 *
 * @return array<int, array{tipo: string, mensaje: string}>
 */
function get_flashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);

    return is_array($flashes) ? $flashes : [];
}

/** Genera (una sola vez) el token CSRF de la sesión. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

/** Imprime el campo oculto con el token CSRF. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Comprueba que el token enviado por POST sea válido. */
function csrf_valido(): bool
{
    $enviado = $_POST['csrf_token'] ?? '';
    $guardado = $_SESSION['csrf_token'] ?? '';

    return is_string($enviado)
        && is_string($guardado)
        && $guardado !== ''
        && hash_equals($guardado, $enviado);
}

/** Corta la petición si el token CSRF no es válido. */
function requerir_csrf(): void
{
    if (!csrf_valido()) {
        http_response_code(419);
        exit('La sesión expiró o el formulario no es válido. Vuelve a intentarlo.');
    }
}

/** Formatea un número como precio. */
function precio(float|int|string|null $valor): string
{
    return '$' . number_format((float) $valor, 2, '.', ',');
}

/** Formatea una fecha Y-m-d como d/m/Y. */
function fecha(?string $fecha): string
{
    if ($fecha === null || $fecha === '') {
        return '—';
    }

    $timestamp = strtotime($fecha);

    return $timestamp !== false ? date('d/m/Y', $timestamp) : '—';
}

/** Devuelve un valor de un array o un valor por defecto. */
function valor(array $datos, string $campo, string $defecto = ''): string
{
    return isset($datos[$campo]) ? (string) $datos[$campo] : $defecto;
}

/** Marca un <option> como seleccionado. */
function seleccionado(mixed $a, mixed $b): string
{
    return (string) $a === (string) $b ? 'selected' : '';
}

/**
 * Tipos de publicación disponibles en el formulario de títulos.
 *
 * @return array<int, string>
 */
function tipos_publicacion(): array
{
    return [
        'business',
        'mod_cook',
        'popular_comp',
        'psychology',
        'trad_cook',
        'UNDECIDED',
    ];
}

/** Devuelve una etiqueta legible para un tipo de publicación. */
function etiqueta_tipo(string $tipo): string
{
    return [
        'business'     => 'Negocios',
        'mod_cook'     => 'Cocina moderna',
        'popular_comp' => 'Informática popular',
        'psychology'   => 'Psicología',
        'trad_cook'    => 'Cocina tradicional',
        'UNDECIDED'    => 'Sin decidir',
    ][$tipo] ?? $tipo;
}
