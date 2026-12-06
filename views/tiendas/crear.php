<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda($db);
$errores = [];

$datos = [
    'id_tienda'     => '',
    'nombre_tienda' => '',
    'direccion'     => '',
    'ciudad'        => '',
    'estado'        => '',
    'pais'          => 'USA',
    'cod_postal'    => '',
    'terminos'      => 'Net 30',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requerir_csrf();

    $datos = [
        'id_tienda'     => strtoupper(trim((string) ($_POST['id_tienda'] ?? ''))),
        'nombre_tienda' => trim((string) ($_POST['nombre_tienda'] ?? '')),
        'direccion'     => trim((string) ($_POST['direccion'] ?? '')),
        'ciudad'        => trim((string) ($_POST['ciudad'] ?? '')),
        'estado'        => strtoupper(trim((string) ($_POST['estado'] ?? ''))),
        'pais'          => strtoupper(trim((string) ($_POST['pais'] ?? ''))),
        'cod_postal'    => trim((string) ($_POST['cod_postal'] ?? '')),
        'terminos'      => trim((string) ($_POST['terminos'] ?? '')),
    ];

    $errores = $tiendaModel->validar($datos);

    if ($errores === [] && $tiendaModel->existeId($datos['id_tienda'])) {
        $errores['id_tienda'] = 'Ya existe una tienda con ese ID.';
    }

    if ($errores === []) {
        try {
            if ($tiendaModel->create($datos)) {
                flash('success', 'La tienda «' . $datos['nombre_tienda'] . '» se registró correctamente.');
                redirect('views/tiendas/index.php');
            }

            $errores['general'] = 'No se pudo guardar la tienda. Inténtalo de nuevo.';
        } catch (PDOException $error) {
            $errores['general'] = APP_ENV === 'local'
                ? 'Error de base de datos: ' . $error->getMessage()
                : 'Ocurrió un error al guardar en la base de datos.';
        }
    }
}

$pageTitle = 'Nueva tienda';
$active = 'tiendas';
$accion = url('views/tiendas/crear.php');
$textoBoton = 'Guardar tienda';
$esEdicion = false;

require __DIR__ . '/../../includes/header.php';
?>

<div class="page-header">
    <div>
        <div class="breadcrumb-lite">
            <a href="<?= e(url('index.php')) ?>">Inicio</a>
            <i class="bi bi-chevron-right"></i>
            <a href="<?= e(url('views/tiendas/index.php')) ?>">Tiendas</a>
            <i class="bi bi-chevron-right"></i>
            <span>Nueva</span>
        </div>
        <h2>Registrar nueva tienda</h2>
        <p>Completa los datos del nuevo punto de la red de distribución.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-xl-9">
        <section class="panel">
            <div class="panel-header">
                <h3><i class="bi bi-shop me-1 text-primary"></i> Datos de la tienda</h3>
                <span class="badge-soft indigo">Los campos con * son obligatorios</span>
            </div>
            <div class="panel-body">
                <?php require __DIR__ . '/_formulario.php'; ?>
            </div>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
