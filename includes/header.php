<?php
declare(strict_types=1);

if (!defined('APP_NAME')) {
    require_once __DIR__ . '/bootstrap.php';
}

$pageTitle = $pageTitle ?? 'Panel de control';
$active = $active ?? '';
$flashes = get_flashes();

$tiposFlash = [
    'success' => ['clase' => 'success', 'icono' => 'check-circle-fill'],
    'danger'  => ['clase' => 'danger',  'icono' => 'exclamation-octagon-fill'],
    'warning' => ['clase' => 'warning', 'icono' => 'exclamation-triangle-fill'],
    'info'    => ['clase' => 'info',    'icono' => 'info-circle-fill'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="BookManager · Sistema de gestión de librería con PHP, PDO y MySQL.">
    <title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>

    <link rel="icon" type="image/svg+xml" href="<?= e(asset('favicon.svg')) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body>
<a class="skip-link" href="#contenido">Saltar al contenido</a>

<aside class="sidebar" id="sidebar" aria-label="Menú principal">
    <a class="brand" href="<?= e(url('index.php')) ?>">
        <span class="brand-icon"><i class="bi bi-book-half"></i></span>
        <span>
            <span class="brand-text"><strong>Book</strong>Manager</span>
            <small>Gestión de librería</small>
        </span>
    </a>

    <nav class="sidebar-nav">
        <p class="nav-label">Principal</p>
        <a class="nav-link <?= $active === 'inicio' ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Inicio</span>
        </a>

        <p class="nav-label">Gestión</p>
        <a class="nav-link <?= $active === 'tiendas' ? 'active' : '' ?>" href="<?= e(url('views/tiendas/index.php')) ?>">
            <i class="bi bi-shop-window"></i>
            <span>Tiendas</span>
        </a>
        <a class="nav-link <?= $active === 'titulos' ? 'active' : '' ?>" href="<?= e(url('views/titulos/index.php')) ?>">
            <i class="bi bi-book"></i>
            <span>Títulos</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <span class="env-dot"></span>
        <?= APP_ENV === 'local' ? 'Entorno local' : 'Servidor de producción' ?>
        <small>PHP <?= e(PHP_VERSION) ?> · MySQL / PDO</small>
    </div>
</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="main">
    <header class="topbar">
        <button class="sidebar-toggle" id="sidebarToggle" type="button"
                aria-label="Abrir menú" aria-controls="sidebar" aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>

        <div class="topbar-title">
            <span class="eyebrow">BookManager</span>
            <h1><?= e($pageTitle) ?></h1>
        </div>

        <div class="topbar-user">
            <span class="avatar" aria-hidden="true">A</span>
            <div>
                <strong>Administrador</strong>
                <small>Panel general</small>
            </div>
        </div>
    </header>

    <main class="content" id="contenido">
        <?php foreach ($flashes as $mensaje): ?>
            <?php
            $tipo = isset($tiposFlash[$mensaje['tipo']]) ? $mensaje['tipo'] : 'info';
            $configFlash = $tiposFlash[$tipo];
            ?>
            <div class="alert alert-<?= e($configFlash['clase']) ?> alert-dismissible fade show alert-auto shadow-sm" role="alert">
                <i class="bi bi-<?= e($configFlash['icono']) ?> me-1"></i>
                <?= e($mensaje['mensaje']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endforeach; ?>
