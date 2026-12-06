<?php
declare(strict_types=1);

/**
 * Formulario reutilizable para crear y editar títulos.
 *
 * Variables esperadas:
 * @var array<string, mixed>              $datos
 * @var array<string, string>             $errores
 * @var array<int, array<string, mixed>>  $publicadores
 * @var array<int, string>                $tipos
 * @var string                            $accion
 * @var string                            $textoBoton
 * @var bool                              $esEdicion
 */

$tieneError = static fn (string $campo): string => isset($errores[$campo]) ? ' is-invalid' : '';
$tipoActual = valor($datos, 'tipo');
$tiposDisponibles = $tipos;
if ($tipoActual !== '' && !in_array($tipoActual, $tiposDisponibles, true)) {
    $tiposDisponibles[] = $tipoActual;
}
$contratoActivo = valor($datos, 'contrato', '1') === '1';
?>

<form method="post" action="<?= e($accion) ?>" class="needs-validation" novalidate>
    <?= csrf_field() ?>

    <?php if (isset($errores['general'])): ?>
        <div class="alert alert-danger d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-octagon-fill mt-1"></i>
            <div><?= e($errores['general']) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($publicadores === []): ?>
        <div class="alert alert-warning d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
            <div>
                No hay editoriales registradas en <code>publicadores</code>.
                Importa los datos de ejemplo o agrega una editorial antes de crear títulos.
            </div>
        </div>
    <?php endif; ?>

    <p class="form-section-title">Identificación del título</p>

    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label" for="id_titulo">ID del título <span class="req">*</span></label>
            <input type="text"
                   class="form-control<?= $tieneError('id_titulo') ?>"
                   id="id_titulo"
                   name="id_titulo"
                   value="<?= e(valor($datos, 'id_titulo')) ?>"
                   maxlength="6"
                   pattern="[A-Za-z0-9-]{1,6}"
                   placeholder="Ej.: BU1032"
                   <?= $esEdicion ? 'readonly' : 'required' ?>>
            <div class="form-text">
                <?= $esEdicion ? 'El ID no se puede modificar.' : 'Hasta 6 letras, números o guiones.' ?>
            </div>
            <?php if (isset($errores['id_titulo'])): ?>
                <div class="invalid-feedback"><?= e($errores['id_titulo']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="tipo">Tipo de publicación <span class="req">*</span></label>
            <select class="form-select<?= $tieneError('tipo') ?>" id="tipo" name="tipo" required>
                <option value="">Selecciona un tipo...</option>
                <?php foreach ($tiposDisponibles as $tipo): ?>
                    <option value="<?= e($tipo) ?>" <?= seleccionado($tipo, $tipoActual) ?>>
                        <?= e($tipo) ?> — <?= e(etiqueta_tipo($tipo)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errores['tipo'])): ?>
                <div class="invalid-feedback"><?= e($errores['tipo']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-5">
            <label class="form-label" for="id_pub">Editorial <span class="req">*</span></label>
            <select class="form-select<?= $tieneError('id_pub') ?>" id="id_pub" name="id_pub" required>
                <option value="">Selecciona una editorial...</option>
                <?php foreach ($publicadores as $publicador): ?>
                    <option value="<?= e($publicador['id_pub']) ?>"
                        <?= seleccionado($publicador['id_pub'], valor($datos, 'id_pub')) ?>>
                        <?= e($publicador['nombre_pub']) ?> (<?= e($publicador['id_pub']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errores['id_pub'])): ?>
                <div class="invalid-feedback"><?= e($errores['id_pub']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-12">
            <label class="form-label" for="titulo">Título del libro <span class="req">*</span></label>
            <input type="text"
                   class="form-control<?= $tieneError('titulo') ?>"
                   id="titulo"
                   name="titulo"
                   value="<?= e(valor($datos, 'titulo')) ?>"
                   maxlength="60"
                   placeholder="Ej.: The Busy Executive's Database Guide"
                   required>
            <?php if (isset($errores['titulo'])): ?>
                <div class="invalid-feedback"><?= e($errores['titulo']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <p class="form-section-title mt-4">Datos comerciales</p>

    <div class="row g-3">
        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="precio">Precio <span class="req">*</span></label>
            <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number"
                       class="form-control<?= $tieneError('precio') ?>"
                       id="precio"
                       name="precio"
                       value="<?= e(valor($datos, 'precio', '0.00')) ?>"
                       min="0"
                       max="99999999.99"
                       step="0.01"
                       inputmode="decimal"
                       required>
            </div>
            <?php if (isset($errores['precio'])): ?>
                <div class="invalid-feedback d-block"><?= e($errores['precio']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="avance">Avance</label>
            <div class="input-group">
                <span class="input-group-text">$</span>
                <input type="number"
                       class="form-control<?= $tieneError('avance') ?>"
                       id="avance"
                       name="avance"
                       value="<?= e(valor($datos, 'avance', '0.00')) ?>"
                       min="0"
                       step="0.01"
                       inputmode="decimal">
            </div>
            <?php if (isset($errores['avance'])): ?>
                <div class="invalid-feedback d-block"><?= e($errores['avance']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-sm-6 col-lg-3">
            <label class="form-label" for="total_ventas">Total de ventas</label>
            <input type="number"
                   class="form-control<?= $tieneError('total_ventas') ?>"
                   id="total_ventas"
                   name="total_ventas"
                   value="<?= e(valor($datos, 'total_ventas', '0')) ?>"
                   min="0"
                   step="1"
                   inputmode="numeric">
            <?php if (isset($errores['total_ventas'])): ?>
                <div class="invalid-feedback d-block"><?= e($errores['total_ventas']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-sm-6 col-lg-3">
            <label class="form-label d-block">Contrato</label>
            <input type="hidden" name="contrato" value="0">
            <div class="form-check form-switch mt-1">
                <input class="form-check-input" type="checkbox" role="switch"
                       id="contrato" name="contrato" value="1"
                       <?= $contratoActivo ? 'checked' : '' ?>>
                <label class="form-check-label" for="contrato">Título bajo contrato</label>
            </div>
            <?php if (isset($errores['contrato'])): ?>
                <div class="invalid-feedback d-block"><?= e($errores['contrato']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="fecha_pub">Fecha de publicación <span class="req">*</span></label>
            <input type="date"
                   class="form-control<?= $tieneError('fecha_pub') ?>"
                   id="fecha_pub"
                   name="fecha_pub"
                   value="<?= e(valor($datos, 'fecha_pub')) ?>"
                   required>
            <?php if (isset($errores['fecha_pub'])): ?>
                <div class="invalid-feedback"><?= e($errores['fecha_pub']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-8">
            <label class="form-label" for="notas">Notas / descripción</label>
            <textarea class="form-control<?= $tieneError('notas') ?>"
                      id="notas"
                      name="notas"
                      maxlength="255"
                      rows="3"
                      placeholder="Breve descripción del libro (opcional)"><?= e(valor($datos, 'notas')) ?></textarea>
            <?php if (isset($errores['notas'])): ?>
                <div class="invalid-feedback"><?= e($errores['notas']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-light px-3" href="<?= e(url('views/titulos/index.php')) ?>">
            <i class="bi bi-arrow-left me-1"></i> Cancelar
        </a>
        <button class="btn btn-primary px-4" type="submit" <?= $publicadores === [] ? 'disabled' : '' ?>>
            <i class="bi bi-check2-circle me-1"></i> <?= e($textoBoton) ?>
        </button>
    </div>
</form>
