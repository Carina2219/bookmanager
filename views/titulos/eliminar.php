<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo($db);

$id = trim((string) ($_GET['id'] ?? ''));
$titulo = $id !== '' ? $tituloModel->getById($id) : null;

if ($titulo === null) {
    flash('danger', 'El título que intentas eliminar no existe.');
    redirect('views/titulos/index.php');
}

$errorGeneral = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requerir_csrf();

    try {
        if ($tituloModel->delete($id)) {
            flash('success', 'El título «' . $titulo['titulo'] . '» se eliminó correctamente.');
            redirect('views/titulos/index.php');
        }

        $errorGeneral = 'No se pudo eliminar el título. Inténtalo de nuevo.';
    } catch (PDOException $error) {
        $errorGeneral = APP_ENV === 'local'
            ? 'No se puede eliminar: ' . $error->getMessage()
            : 'No se puede eliminar el título porque tiene registros relacionados.';
    }
}

$pageTitle = 'Eliminar título';
$active = 'titulos';

require __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="<?= e(url('index.php')) ?>">Inicio</a>
            <i class="bi bi-chevron-right"></i>
            <a href="<?= e(url('views/titulos/index.php')) ?>">Títulos</a>
            <i class="bi bi-chevron-right"></i>
            <span>Eliminar</span>
        </div>
        <h2>Eliminar título</h2>
        <p>Esta acción es permanente y no se puede deshacer.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8">
        <section class="danger-panel">
            <div class="danger-header">
                <div class="danger-icon"><i class="bi bi-trash3"></i></div>
                <h2>¿Eliminar «<?= e($titulo['titulo']) ?>»?</h2>
                <p>El libro se borrará del catálogo de forma definitiva.</p>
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
                    <dd><span class="id-chip"><?= e($titulo['id_titulo']) ?></span></dd>

                    <dt>Título</dt>
                    <dd><?= e($titulo['titulo']) ?></dd>

                    <dt>Tipo</dt>
                    <dd><?= e($titulo['tipo']) ?></dd>

                    <dt>Editorial</dt>
                    <dd><?= e($titulo['nombre_pub']) ?></dd>

                    <dt>Precio</dt>
                    <dd><?= e(precio($titulo['precio'])) ?></dd>

                    <dt>Total de ventas</dt>
                    <dd><?= number_format((int) $titulo['total_ventas']) ?></dd>

                    <dt>Contrato</dt>
                    <dd>
                        <?php if (($titulo['contrato'] ?? '0') === '1'): ?>
                            <span class="badge-soft emerald">Sí</span>
                        <?php else: ?>
                            <span class="badge-soft slate">No</span>
                        <?php endif; ?>
                    </dd>

                    <dt>Fecha de publicación</dt>
                    <dd><?= e(fecha($titulo['fecha_pub'])) ?></dd>

                    <?php if (!empty($titulo['notas'])): ?>
                        <dt>Notas</dt>
                        <dd><?= e($titulo['notas']) ?></dd>
                    <?php endif; ?>
                </dl>

                <form method="post"
                      action="<?= e(url('views/titulos/eliminar.php?id=' . rawurlencode($id))) ?>"
                      data-confirm="¿Seguro que deseas eliminar el título «<?= e($titulo['titulo']) ?>»? Esta acción no se puede deshacer.">
                    <?= csrf_field() ?>

                    <div class="form-actions">
                        <a class="btn btn-light px-3" href="<?= e(url('views/titulos/index.php')) ?>">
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
