<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$tipos = tipos_publicacion();

$id = trim((string) ($_GET['id'] ?? ''));
$titulo = $id !== '' ? $tituloModel->getById($id) : null;

if ($titulo === null) {
    flash('danger', 'El título solicitado no existe.');
    redirect('views/titulos/index.php');
}

$errores = [];
$datos = [
    'id_titulo'    => (string) $titulo['id_titulo'],
    'titulo'       => (string) $titulo['titulo'],
    'tipo'         => (string) $titulo['tipo'],
    'id_pub'       => (string) $titulo['id_pub'],
    'precio'       => number_format((float) ($titulo['precio'] ?? 0), 2, '.', ''),
    'avance'       => number_format((float) ($titulo['avance'] ?? 0), 2, '.', ''),
    'total_ventas' => (string) ($titulo['total_ventas'] ?? '0'),
    'fecha_pub'    => (string) ($titulo['fecha_pub'] ?? ''),
    'notas'        => (string) ($titulo['notas'] ?? ''),
    'contrato'     => (string) ($titulo['contrato'] ?? '0'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requerir_csrf();

    $datos = [
        // El ID se toma de la URL: es la clave primaria y no se modifica.
        'id_titulo'    => $id,
        'titulo'       => trim((string) ($_POST['titulo'] ?? '')),
        'tipo'         => trim((string) ($_POST['tipo'] ?? '')),
        'id_pub'       => trim((string) ($_POST['id_pub'] ?? '')),
        'precio'       => trim((string) ($_POST['precio'] ?? '')),
        'avance'       => trim((string) ($_POST['avance'] ?? '0')),
        'total_ventas' => trim((string) ($_POST['total_ventas'] ?? '0')),
        'fecha_pub'    => trim((string) ($_POST['fecha_pub'] ?? '')),
        'notas'        => trim((string) ($_POST['notas'] ?? '')),
        'contrato'     => trim((string) ($_POST['contrato'] ?? '0')),
    ];

    $errores = $tituloModel->validar($datos, true, $id);

    if ($errores === []) {
        try {
            if ($tituloModel->update($id, $datos)) {
                flash('success', 'El título «' . $datos['titulo'] . '» se actualizó correctamente.');
                redirect('views/titulos/index.php');
            }

            $errores['general'] = 'No se pudieron guardar los cambios. Inténtalo de nuevo.';
        } catch (PDOException $error) {
            $errores['general'] = APP_ENV === 'local'
                ? 'Error de base de datos: ' . $error->getMessage()
                : 'Ocurrió un error al actualizar la base de datos.';
        }
    }
}

$pageTitle = 'Editar título';
$active = 'titulos';
$accion = url('views/titulos/editar.php?id=' . rawurlencode($id));
$textoBoton = 'Guardar cambios';
$esEdicion = true;

require __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="<?= e(url('index.php')) ?>">Inicio</a>
            <i class="bi bi-chevron-right"></i>
            <a href="<?= e(url('views/titulos/index.php')) ?>">Títulos</a>
            <i class="bi bi-chevron-right"></i>
            <span>Editar</span>
        </div>
        <h2>Editar título</h2>
        <p>Actualiza los datos de «<?= e($titulo['titulo']) ?>».</p>
    </div>
    <a class="btn btn-soft-danger px-3" href="<?= e(url('views/titulos/eliminar.php?id=' . rawurlencode($id))) ?>">
        <i class="bi bi-trash3 me-1"></i> Eliminar
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xxl-10">
        <section class="panel">
            <div class="panel-header">
                <h3><i class="bi bi-pencil-square me-1 text-primary"></i> Datos del título</h3>
                <span class="id-chip"><?= e($id) ?></span>
            </div>
            <div class="panel-body">
                <?php require __DIR__ . '/_formulario.php'; ?>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
