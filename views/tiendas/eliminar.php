<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda($db);

$id = trim((string) ($_GET['id'] ?? ''));
$tienda = $id !== '' ? $tiendaModel->getById($id) : null;

if ($tienda === null) {
    flash('danger', 'La tienda que intentas eliminar no existe.');
    redirect('views/tiendas/index.php');
}

$errorGeneral = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requerir_csrf();

    try {
        if ($tiendaModel->delete($id)) {
            flash('success', 'La tienda «' . $tienda['nombre_tienda'] . '» se eliminó correctamente.');
            redirect('views/tiendas/index.php');
        }

        $errorGeneral = 'No se pudo eliminar la tienda. Inténtalo de nuevo.';
    } catch (PDOException $error) {
        $errorGeneral = APP_ENV === 'local'
            ? 'No se puede eliminar: ' . $error->getMessage()
            : 'No se puede eliminar la tienda porque tiene registros relacionados.';
    }
}

$pageTitle = 'Eliminar tienda';
$active = 'tiendas';

require __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="<?= e(url('index.php')) ?>">Inicio</a>
            <i class="bi bi-chevron-right"></i>
            <a href="<?= e(url('views/tiendas/index.php')) ?>">Tiendas</a>
            <i class="bi bi-chevron-right"></i>
            <span>Eliminar</span>
        </div>
        <h2>Eliminar tienda</h2>
        <p>Esta acción es permanente y no se puede deshacer.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8">
        <section class="danger-panel">
            <div class="danger-header">
                <div class="danger-icon"><i class="bi bi-trash3"></i></div>
                <h2>¿Eliminar «<?= e($tienda['nombre_tienda']) ?>»?</h2>
                <p>La tienda se borrará de la base de datos de forma definitiva.</p>
            </div>

            <div class="panel-body">
                <?php if ($errorGeneral !== ''): ?>
                    <div class="alert alert-danger d-flex align-items-start gap-2">
                        <i class="bi bi-exclamation-octagon-fill mt-1"></i>
                        <div><?= e($errorGeneral) ?></div>
                    </div>
                <?php endif; ?>

                <dl class="detail-list">
                    <dt>ID</dt>
                    <dd><span class="id-chip"><?= e($tienda['id_tienda']) ?></span></dd>

                    <dt>Nombre</dt>
                    <dd><?= e($tienda['nombre_tienda']) ?></dd>

                    <dt>Dirección</dt>
                    <dd><?= e($tienda['direccion']) ?></dd>

                    <dt>Ciudad</dt>
                    <dd><?= e($tienda['ciudad']) ?></dd>

                    <dt>Estado / país</dt>
                    <dd><?= e(trim($tienda['estado'] . ' · ' . $tienda['pais'], ' ·')) ?></dd>

                    <dt>Código postal</dt>
                    <dd><?= e(!empty($tienda['cod_postal']) ? $tienda['cod_postal'] : '—') ?></dd>

                    <dt>Términos</dt>
                    <dd><?= e(!empty($tienda['terminos']) ? $tienda['terminos'] : '—') ?></dd>
                </dl>

                <form method="post"
                      action="<?= e(url('views/tiendas/eliminar.php?id=' . $id)) ?>"
                      data-confirm="¿Seguro que deseas eliminar la tienda «<?= e($tienda['nombre_tienda']) ?>»? Esta acción no se puede deshacer.">
                    <?= csrf_field() ?>

                    <div class="form-actions">
                        <a class="btn btn-light px-3" href="<?= e(url('views/tiendas/index.php')) ?>">
                            <i class="bi bi-arrow-left me-1"></i> Cancelar
                        </a>
                        <button class="btn btn-danger px-4" type="submit">
                            <i class="bi bi-trash3 me-1"></i> Eliminar definitivamente
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
