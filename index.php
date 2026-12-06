<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas = $tiendaModel->contar();
$totalTitulos = $tituloModel->contar();
$totalPublicadores = $tituloModel->contarPublicadores();
$precioPromedio = $tituloModel->promedioPrecio();
$ultimosTitulos = $tituloModel->recientes(8);

$pageTitle = 'Panel de control';
$active = 'inicio';

require __DIR__ . '/includes/header.php';
?>

<section class="hero mb-4">
    <div class="hero-content">
        <span class="hero-badge"><i class="bi bi-stars"></i> Sistema de gestión de librería</span>
        <h2>Bienvenido a BookManager</h2>
        <p>
            Administra el inventario de títulos y la red de tiendas desde un solo lugar.
            Toda la información se guarda en MySQL mediante PHP orientado a objetos y
            sentencias preparadas con PDO.
        </p>
        <div class="hero-actions">
            <a class="btn btn-hero px-3 py-2" href="<?= e(url('views/titulos/crear.php')) ?>">
                <i class="bi bi-plus-lg me-1"></i> Registrar título
            </a>
            <a class="btn btn-hero-ghost px-3 py-2" href="<?= e(url('views/tiendas/crear.php')) ?>">
                <i class="bi bi-shop me-1"></i> Nueva tienda
            </a>
        </div>
    </div>
</section>

<div class="row g-3 g-lg-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <article class="stat-card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Títulos registrados</div>
                    <p class="stat-value"><?= number_format($totalTitulos) ?></p>
                </div>
                <span class="stat-icon indigo"><i class="bi bi-book"></i></span>
            </div>
            <div class="stat-hint">Libros disponibles en el catálogo</div>
        </article>
    </div>

    <div class="col-sm-6 col-xl-3">
        <article class="stat-card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Tiendas</div>
                    <p class="stat-value"><?= number_format($totalTiendas) ?></p>
                </div>
                <span class="stat-icon emerald"><i class="bi bi-shop-window"></i></span>
            </div>
            <div class="stat-hint">Puntos de la red de distribución</div>
        </article>
    </div>

    <div class="col-sm-6 col-xl-3">
        <article class="stat-card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Editoriales</div>
                    <p class="stat-value"><?= number_format($totalPublicadores) ?></p>
                </div>
                <span class="stat-icon amber"><i class="bi bi-buildings"></i></span>
            </div>
            <div class="stat-hint">Publicadores asociados a los títulos</div>
        </article>
    </div>

    <div class="col-sm-6 col-xl-3">
        <article class="stat-card">
            <div class="stat-top">
                <div>
                    <div class="stat-label">Precio promedio</div>
                    <p class="stat-value"><?= e(precio($precioPromedio)) ?></p>
                </div>
                <span class="stat-icon sky"><i class="bi bi-tag"></i></span>
            </div>
            <div class="stat-hint">Promedio del catálogo actual</div>
        </article>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <section class="panel h-100">
            <div class="panel-header">
                <h3><i class="bi bi-clock-history me-1 text-primary"></i> Títulos recientes</h3>
                <a class="btn btn-light btn-sm" href="<?= e(url('views/titulos/index.php')) ?>">
                    Ver todos <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <?php if ($ultimosTitulos === []): ?>
                <div class="empty-state">
                    <div class="empty-icon"><i class="bi bi-journal-plus"></i></div>
                    <h3>Aún no hay títulos</h3>
                    <p>Registra el primer libro para comenzar a construir el catálogo.</p>
                    <a class="btn btn-primary btn-sm" href="<?= e(url('views/titulos/crear.php')) ?>">
                        <i class="bi bi-plus-lg me-1"></i> Crear título
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Editorial</th>
                                <th class="text-end">Precio</th>
                                <th>Publicado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ultimosTitulos as $libro): ?>
                                <tr>
                                    <td><span class="id-chip"><?= e($libro['id_titulo']) ?></span></td>
                                    <td class="cell-title"><?= e($libro['titulo']) ?></td>
                                    <td class="text-secondary"><?= e($libro['nombre_pub']) ?></td>
                                    <td class="text-end price"><?= e(precio($libro['precio'])) ?></td>
                                    <td class="text-secondary"><?= e(fecha($libro['fecha_pub'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <div class="col-lg-4">
        <section class="panel mb-4">
            <div class="panel-header">
                <h3><i class="bi bi-lightning-charge me-1 text-warning"></i> Accesos rápidos</h3>
            </div>
            <div class="panel-body d-grid gap-2">
                <a class="quick-link" href="<?= e(url('views/tiendas/crear.php')) ?>">
                    <span class="stat-icon emerald"><i class="bi bi-shop"></i></span>
                    <span><strong>Nueva tienda</strong><small>Agregar un punto de venta</small></span>
                </a>
                <a class="quick-link" href="<?= e(url('views/titulos/crear.php')) ?>">
                    <span class="stat-icon indigo"><i class="bi bi-journal-plus"></i></span>
                    <span><strong>Nuevo título</strong><small>Registrar un libro</small></span>
                </a>
                <a class="quick-link" href="<?= e(url('views/titulos/index.php')) ?>">
                    <span class="stat-icon amber"><i class="bi bi-search"></i></span>
                    <span><strong>Consultar catálogo</strong><small>Buscar por título o editorial</small></span>
                </a>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <h3><i class="bi bi-shield-check me-1 text-success"></i> Estado del sistema</h3>
            </div>
            <div class="panel-body">
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="small text-secondary">Conexión MySQL</span>
                    <span class="badge-soft emerald"><i class="bi bi-check2"></i> Activa</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="small text-secondary">Consultas PDO</span>
                    <span class="badge-soft emerald">Preparadas</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="small text-secondary">Entorno</span>
                    <span class="badge-soft <?= APP_ENV === 'local' ? 'sky' : 'indigo' ?>">
                        <?= APP_ENV === 'local' ? 'Local' : 'Producción' ?>
                    </span>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-2">
                    <span class="small text-secondary">PHP</span>
                    <span class="badge-soft slate"><?= e(PHP_VERSION) ?></span>
                </div>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
