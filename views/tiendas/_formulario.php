<?php
declare(strict_types=1);

/**
 * Formulario reutilizable para crear y editar tiendas.
 *
 * Variables esperadas:
 * @var array<string, mixed>  $datos
 * @var array<string, string> $errores
 * @var string                $accion
 * @var string                $textoBoton
 * @var bool                  $esEdicion
 */

$tieneError = static fn (string $campo): string => isset($errores[$campo]) ? ' is-invalid' : '';
?>

<form method="post" action="<?= e($accion) ?>" class="needs-validation" novalidate>
    <?= csrf_field() ?>

    <?php if (isset($errores['general'])): ?>
        <div class="alert alert-danger d-flex align-items-start gap-2">
            <i class="bi bi-exclamation-octagon-fill mt-1"></i>
            <div><?= e($errores['general']) ?></div>
        </div>
    <?php endif; ?>

    <p class="form-section-title">Información de la tienda</p>

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label" for="id_tienda">ID de la tienda <span class="req">*</span></label>
            <input type="text"
                   class="form-control<?= $tieneError('id_tienda') ?>"
                   id="id_tienda"
                   name="id_tienda"
                   value="<?= e(valor($datos, 'id_tienda')) ?>"
                   maxlength="4"
                   pattern="[A-Za-z0-9-]{1,4}"
                   placeholder="Ej.: 7066"
                   <?= $esEdicion ? 'readonly' : 'required' ?>>
            <div class="form-text">
                <?= $esEdicion ? 'El ID no se puede modificar.' : 'Hasta 4 letras, números o guiones.' ?>
            </div>
            <?php if (isset($errores['id_tienda'])): ?>
                <div class="invalid-feedback"><?= e($errores['id_tienda']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-8">
            <label class="form-label" for="nombre_tienda">Nombre de la tienda <span class="req">*</span></label>
            <input type="text"
                   class="form-control<?= $tieneError('nombre_tienda') ?>"
                   id="nombre_tienda"
                   name="nombre_tienda"
                   value="<?= e(valor($datos, 'nombre_tienda')) ?>"
                   maxlength="40"
                   placeholder="Ej.: Barnum's"
                   required>
            <?php if (isset($errores['nombre_tienda'])): ?>
                <div class="invalid-feedback"><?= e($errores['nombre_tienda']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-12">
            <label class="form-label" for="direccion">Dirección <span class="req">*</span></label>
            <input type="text"
                   class="form-control<?= $tieneError('direccion') ?>"
                   id="direccion"
                   name="direccion"
                   value="<?= e(valor($datos, 'direccion')) ?>"
                   maxlength="40"
                   placeholder="Calle, número, sector"
                   required>
            <?php if (isset($errores['direccion'])): ?>
                <div class="invalid-feedback"><?= e($errores['direccion']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="ciudad">Ciudad <span class="req">*</span></label>
            <input type="text"
                   class="form-control<?= $tieneError('ciudad') ?>"
                   id="ciudad"
                   name="ciudad"
                   value="<?= e(valor($datos, 'ciudad')) ?>"
                   maxlength="15"
                   placeholder="Ej.: Tustin"
                   required>
            <?php if (isset($errores['ciudad'])): ?>
                <div class="invalid-feedback"><?= e($errores['ciudad']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-2">
            <label class="form-label" for="estado">Estado</label>
            <input type="text"
                   class="form-control<?= $tieneError('estado') ?>"
                   id="estado"
                   name="estado"
                   value="<?= e(valor($datos, 'estado')) ?>"
                   maxlength="2"
                   placeholder="CA">
            <div class="form-text">2 letras.</div>
            <?php if (isset($errores['estado'])): ?>
                <div class="invalid-feedback"><?= e($errores['estado']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-2">
            <label class="form-label" for="pais">País</label>
            <input type="text"
                   class="form-control<?= $tieneError('pais') ?>"
                   id="pais"
                   name="pais"
                   value="<?= e(valor($datos, 'pais')) ?>"
                   maxlength="3"
                   placeholder="USA">
            <div class="form-text">3 letras.</div>
            <?php if (isset($errores['pais'])): ?>
                <div class="invalid-feedback"><?= e($errores['pais']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-2">
            <label class="form-label" for="cod_postal">Código postal</label>
            <input type="text"
                   class="form-control<?= $tieneError('cod_postal') ?>"
                   id="cod_postal"
                   name="cod_postal"
                   value="<?= e(valor($datos, 'cod_postal')) ?>"
                   maxlength="5"
                   placeholder="92789">
            <div class="form-text">Hasta 5.</div>
            <?php if (isset($errores['cod_postal'])): ?>
                <div class="invalid-feedback"><?= e($errores['cod_postal']) ?></div>
            <?php endif; ?>
        </div>

        <div class="col-md-2">
            <label class="form-label" for="terminos">Términos</label>
            <input type="text"
                   class="form-control<?= $tieneError('terminos') ?>"
                   id="terminos"
                   name="terminos"
                   value="<?= e(valor($datos, 'terminos')) ?>"
                   maxlength="6"
                   placeholder="Net 30">
            <div class="form-text">Ej.: Net 30.</div>
            <?php if (isset($errores['terminos'])): ?>
                <div class="invalid-feedback"><?= e($errores['terminos']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-light px-3" href="<?= e(url('views/tiendas/index.php')) ?>">
            <i class="bi bi-arrow-left me-1"></i> Cancelar
        </a>
        <button class="btn btn-primary px-4" type="submit">
            <i class="bi bi-check2-circle me-1"></i> <?= e($textoBoton) ?>
        </button>
    </div>
</form>
