<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo($db);
$q = trim((string) ($_GET['q'] ?? ''));

$titulos = $q !== '' ? $tituloModel->buscar($q) : $tituloModel->getAll();
$total = count($titulos);

$claseTipo = static function (string $tipo): string {
    return match ($tipo) {
        'business'     => 'indigo',
        'mod_cook'     => 'amber',
        'popular_comp' => 'rose',
        'psychology'   => 'sky',
        'trad_cook'    => 'emerald',
        default        => 'slate',
    };
};

$pageTitle = 'Títulos';
$active = 'titulos';

require __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="<?= e(url('index.php')) ?>">Inicio</a>
            <i class="bi bi-chevron-right"></i>
            <span>Títulos</span>
        </div>
        <h2>Catálogo de títulos</h2>
        <p>Gestiona los libros, sus precios y la editorial a la que pertenecen.</p>
    </div>
    <a class="btn btn-primary px-3" href="<?= e(url('views/titulos/crear.php')) ?>">
        <i class="bi bi-plus-lg me-1"></i> Nuevo título
    </a>
</div>

<section class="panel">
    <div class="panel-header">
        <div>
            <h3><i class="bi bi-book me-1 text-primary"></i> Libros registrados</h3>
            <span class="text-secondary small">
                <?= number_format($total) ?> <?= $total === 1 ? 'título encontrado' : 'títulos encontrados' ?>
            </span>
        </div>

        <form class="d-flex gap-2" method="get" action="<?= e(url('views/titulos/index.php')) ?>" role="search">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search"
                       class="form-control search-input"
                       name="q"
                       value="<?= e($q) ?>"
                       placeholder="Buscar título o editorial..."
                       aria-label="Buscar títulos">
            </div>
            <button class="btn btn-light px-3" type="submit">Buscar</button>
            <?php if ($q !== ''): ?>
                <a class="btn btn-light px-3" href="<?= e(url('views/titulos/index.php')) ?>" title="Limpiar búsqueda">
                    <i class="bi bi-x-lg"></i>
                </a>
            <?php endif; ?>
        </form>
    </div>

    <?php if ($titulos === []): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-journal-x"></i></div>
            <h3><?= $q !== '' ? 'Sin resultados' : 'Todavía no hay títulos' ?></h3>
            <p>
                <?= $q !== ''
                    ? 'No encontramos títulos que coincidan con «' . e($q) . '». Prueba con otro término.'
                    : 'Registra el primer libro para comenzar a construir el catálogo de la librería.' ?>
            </p>
            <?php if ($q !== ''): ?>
                <a class="btn btn-light btn-sm" href="<?= e(url('views/titulos/index.php')) ?>">Ver todos</a>
            <?php else: ?>
                <a class="btn btn-primary btn-sm" href="<?= e(url('views/titulos/crear.php')) ?>">
                    <i class="bi bi-plus-lg me-1"></i> Crear título
                </a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle table-titulos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Editorial</th>
                        <th class="text-end">Precio</th>
                        <th class="text-end">Ventas</th>
                        <th>Publicado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($titulos as $libro): ?>
                        <tr>
                            <td><span class="id-chip"><?= e($libro['id_titulo']) ?></span></td>
                            <td>
                                <span class="cell-title"><?= e($libro['titulo']) ?></span>
                                <?php if (!empty($libro['notas'])): ?>
                                    <span class="cell-sub text-truncate" style="max-width: 320px;">
                                        <?= e($libro['notas']) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge-soft <?= e($claseTipo((string) $libro['tipo'])) ?>">
                                    <?= e(etiqueta_tipo((string) $libro['tipo'])) ?>
                                </span>
                            </td>
                            <td class="text-secondary"><?= e($libro['nombre_pub']) ?></td>
                            <td class="text-end price"><?= e(precio($libro['precio'])) ?></td>
                            <td class="text-end"><?= number_format((int) $libro['total_ventas']) ?></td>
                            <td class="text-secondary"><?= e(fecha($libro['fecha_pub'])) ?></td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-soft-primary btn-icon"
                                       href="<?= e(url('views/titulos/editar.php?id=' . rawurlencode((string) $libro['id_titulo']))) ?>"
                                       title="Editar título" aria-label="Editar <?= e($libro['titulo']) ?>">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a class="btn btn-soft-danger btn-icon"
                                       href="<?= e(url('views/titulos/eliminar.php?id=' . rawurlencode((string) $libro['id_titulo']))) ?>"
                                       title="Eliminar título" aria-label="Eliminar <?= e($libro['titulo']) ?>">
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
