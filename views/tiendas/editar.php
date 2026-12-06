<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda($db);

$id = trim((string) ($_GET['id'] ?? ''));
$tienda = $id !== '' ? $tiendaModel->getById($id) : null;

if ($tienda === null) {
    flash('danger', 'La tienda solicitada no existe.');
    redirect('views/tiendas/index.php');
}

$errores = [];
$datos = [
    'id_tienda'     => (string) $tienda['id_tienda'],
    'nombre_tienda' => (string) $tienda['nombre_tienda'],
    'direccion'     => (string) $tienda['direccion'],
    'ciudad'        => (string) $tienda['ciudad'],
    'estado'        => (string) ($tienda['estado'] ?? ''),
    'pais'          => (string) ($tienda['pais'] ?? ''),
    'cod_postal'    => (string) ($tienda['cod_postal'] ?? ''),
    'terminos'      => (string) ($tienda['terminos'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requerir_csrf();

    $datos = [
        'id_tienda'     => $id,
        'nombre_tienda' => trim((string) ($_POST['nombre_tienda'] ?? '')),
        'direccion'     => trim((string) ($_POST['direccion'] ?? '')),
        'ciudad'        => trim((string) ($_POST['ciudad'] ?? '')),
        'estado'        => strtoupper(trim((string) ($_POST['estado'] ?? ''))),
        'pais'          => strtoupper(trim((string) ($_POST['pais'] ?? ''))),
        'cod_postal'    => trim((string) ($_POST['cod_postal'] ?? '')),
        'terminos'      => trim((string) ($_POST['terminos'] ?? '')),
    ];

    $errores = $tiendaModel->validar($datos);

    if ($errores === []) {
        try {
            if ($tiendaModel->update($id, $datos)) {
                flash('success', 'La tienda «' . $datos['nombre_tienda'] . '» se actualizó correctamente.');
                redirect('views/tiendas/index.php');
            }

            $errores['general'] = 'No se pudieron guardar los cambios. Inténtalo de nuevo.';
        } catch (PDOException $error) {
            $errores['general'] = APP_ENV === 'local'
                ? 'Error de base de datos: ' . $error->getMessage()
                : 'Ocurrió un error al actualizar la base de datos.';
        }
    }
}

$pageTitle = 'Editar tienda';
$active = 'tiendas';
$accion = url('views/tiendas/editar.php?id=' . rawurlencode($id));
$textoBoton = 'Guardar cambios';
$esEdicion = true;

require __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="<?= e(url('index.php')) ?>">Inicio</a>
            <i class="bi bi-chevron-right"></i>
            <a href="<?= e(url('views/tiendas/index.php')) ?>">Tiendas</a>
            <i class="bi bi-chevron-right"></i>
            <span>Editar</span>
        </div>
        <h2>Editar tienda</h2>
        <p>Actualiza la información de «<?= e($tienda['nombre_tienda']) ?>».</p>
    </div>
    <a class="btn btn-soft-danger px-3" href="<?= e(url('views/tiendas/eliminar.php?id=' . rawurlencode($id))) ?>">
        <i class="bi bi-trash3 me-1"></i> Eliminar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <section class="panel">
            <div class="panel-header">
                <h3><i class="bi bi-pencil-square me-1 text-primary"></i> Datos de la tienda</h3>
                <span class="id-chip">ID <?= e($id) ?></span>
            </div>
            <div class="panel-body">
                <?php require __DIR__ . '/_formulario.php'; ?>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
