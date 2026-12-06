<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda($db);
$q = trim((string) ($_GET['q'] ?? ''));

$tiendas = $q !== '' ? $tiendaModel->buscar($q) : $tiendaModel->getAll();
$total = count($tiendas);

$pageTitle = 'Tiendas';
$active = 'tiendas';

require __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="<?= e(url('index.php')) ?>">Inicio</a>
            <i class="bi bi-chevron-right"></i>
            <span>Tiendas</span>
        </div>
        <h2>Red de tiendas</h2>
        <p>Consulta, registra y actualiza los puntos de venta de la librería.</p>
    </div>
    <a class="btn btn-primary px-3" href="<?= e(url('views/tiendas/crear.php')) ?>">
        <i class="bi bi-plus-lg me-1"></i> Nueva tienda
    </a>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h3><i class="bi bi-shop-window me-1 text-primary"></i> Listado de tiendas</h3>
            <span class="text-secondary small">
                <?= number_format($total) ?> <?= $total === 1 ? 'tienda encontrada' : 'tiendas encontradas' ?>
            </span>
        </div>

        <form class="d-flex gap-2" method="get" action="<?= e(url('views/tiendas/index.php')) ?>" role="search">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search"
                       class="form-control search-input"
                       name="q"
                       value="<?= e($q) ?>"
                       placeholder="Buscar tienda o ciudad..."
                       aria-label="Buscar tiendas">
            </div>
            <button class="btn btn-light px-3" type="submit">Buscar</button>
            <?php if ($q !== ''): ?>
                <a class="btn btn-light px-3" href="<?= e(url('views/tiendas/index.php')) ?>" title="Limpiar búsqueda">
                    <i class="bi bi-x-lg"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>

    <?php if ($tiendas === []): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-shop"></i></div>
            <h3><?= $q !== '' ? 'Sin resultados' : 'Todavía no hay tiendas' ?></h3>
            <p>
                <?= $q !== ''
                    ? 'No encontramos tiendas que coincidan con «' . e($q) . '». Prueba con otro término.'
                    : 'Registra la primera tienda para comenzar a construir la red de distribución.' ?>
            </p>
            <?php if ($q !== ''): ?>
                <a class="btn btn-light btn-sm" href="<?= e(url('views/tiendas/index.php')) ?>">Ver todas</a>
            <?php else: ?>
                <a class="btn btn-primary btn-sm" href="<?= e(url('views/tiendas/crear.php')) ?>">
                    <i class="bi bi-plus-lg me-1"></i> Crear tienda
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle table-tiendas">
                <thead>
                    <tr>
                        <th style="width: 90px;">ID</th>
                        <th>Tienda</th>
                        <th>Ciudad / Estado</th>
                        <th>País</th>
                        <th>Código postal</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tiendas as $tienda): ?>
                        <tr>
                            <td><span class="id-chip"><?= e($tienda['id_tienda']) ?></span></td>
                            <td>
                                <span class="cell-title"><?= e($tienda['nombre_tienda']) ?></span>
                                <span class="cell-sub"><i class="bi bi-geo-alt me-1"></i><?= e($tienda['direccion']) ?></span>
                            </td>
                            <td>
                                <?= e($tienda['ciudad']) ?>
                                <?php if (!empty($tienda['estado'])): ?>
                                    <span class="cell-sub"><?= e($tienda['estado']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge-soft slate"><?= e($tienda['pais']) ?></span></td>
                            <td>
                                <?php if (!empty($tienda['cod_postal'])): ?>
                                    <span class="badge-soft slate"><?= e($tienda['cod_postal']) ?></span>
                                <?php else: ?>
                                    <span class="text-secondary">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-soft-primary btn-icon"
                                       href="<?= e(url('views/tiendas/editar.php?id=' . $tienda['id_tienda'])) ?>"
                                       title="Editar tienda" aria-label="Editar <?= e($tienda['nombre_tienda']) ?>">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a class="btn btn-soft-danger btn-icon"
                                       href="<?= e(url('views/tiendas/eliminar.php?id=' . $tienda['id_tienda'])) ?>"
                                       title="Eliminar tienda" aria-label="Eliminar <?= e($tienda['nombre_tienda']) ?>">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
