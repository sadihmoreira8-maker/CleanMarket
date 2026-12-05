<?php foreach ($errores as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="mt-3" style="max-width:700px">
    <?php if (!empty($id)): ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    <?php endif; ?>

    <div class="row">
        <div class="col-md-5 mb-3">
            <label class="form-label">RUC *</label>
            <input type="text" name="ruc" class="form-control"
                   maxlength="13" pattern="[0-9]{13}" inputmode="numeric" required
                   title="Debe tener exactamente 13 dígitos"
                   value="<?= e($d['ruc']) ?>">
        </div>
        <div class="col-md-7 mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control"
                   maxlength="15" pattern="[0-9]{7,15}" inputmode="numeric"
                   title="Solo números, entre 7 y 15 dígitos"
                   value="<?= e($d['telefono']) ?>">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Nombre del proveedor *</label>
        <input type="text" name="nombre" class="form-control" maxlength="150" required
               value="<?= e($d['nombre']) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Correo</label>
        <input type="email" name="correo" class="form-control" maxlength="100"
               value="<?= e($d['correo']) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" name="direccion" class="form-control" maxlength="200"
               value="<?= e($d['direccion']) ?>">
    </div>

    <button class="btn btn-primary"><?= e($textoBoton) ?></button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>