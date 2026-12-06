<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$tipos = tipos_publicacion();
$errores = [];

$datos = [
    'id_titulo'    => '',
    'titulo'       => '',
    'tipo'         => '',
    'id_pub'       => '',
    'precio'       => '',
    'avance'       => '0.00',
    'total_ventas' => '0',
    'fecha_pub'    => date('Y-m-d'),
    'notas'        => '',
    'contrato'     => '1',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requerir_csrf();

    $datos = [
        'id_titulo'    => strtoupper(trim((string) ($_POST['id_titulo'] ?? ''))),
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

    $errores = $tituloModel->validar($datos);

    if ($errores === []) {
        try {
            if ($tituloModel->create($datos)) {
                flash('success', 'El título «' . $datos['titulo'] . '» se registró correctamente.');
                redirect('views/titulos/index.php');
            }

            $errores['general'] = 'No se pudo guardar el título. Inténtalo de nuevo.';
        } catch (PDOException $error) {
            $errores['general'] = APP_ENV === 'local'
                ? 'Error de base de datos: ' . $error->getMessage()
                : 'Ocurrió un error al guardar en la base de datos.';
        }
    }
}

$pageTitle = 'Nuevo título';
$active = 'titulos';
$accion = url('views/titulos/crear.php');
$textoBoton = 'Guardar título';
$esEdicion = false;

require __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="<?= e(url('index.php')) ?>">Inicio</a>
            <i class="bi bi-chevron-right"></i>
            <a href="<?= e(url('views/titulos/index.php')) ?>">Títulos</a>
            <i class="bi bi-chevron-right"></i>
            <span>Nuevo</span>
        </div>
        <h2>Registrar nuevo título</h2>
        <p>Agrega un libro al catálogo y asígnalo a una editorial.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-xxl-10">
        <section class="panel">
            <div class="panel-header">
                <h3><i class="bi bi-journal-plus me-1 text-primary"></i> Datos del título</h3>
                <span class="badge-soft indigo">Los campos con * son obligatorios</span>
            </div>
            <div class="panel-body">
                <?php require __DIR__ . '/_formulario.php'; ?>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
