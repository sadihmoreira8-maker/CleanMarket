<?php foreach ($errores as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="mt-3" style="max-width:700px">
    <?php if (!empty($id)): ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    <?php endif; ?>

    <div class="row">
        <div class="col-md-5 mb-3">
            <label class="form-label">Cédula *</label>
            <input type="text" name="cedula" class="form-control"
                   maxlength="10" pattern="[0-9]{10}" inputmode="numeric" required
                   title="Debe tener exactamente 10 dígitos"
                   value="<?= e($d['cedula']) ?>">
        </div>
        <div class="col-md-7 mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control"
                   maxlength="15" pattern="[0-9]{7,15}" inputmode="numeric"
                   title="Solo números, entre 7 y 15 dígitos"
                   value="<?= e($d['telefono']) ?>">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nombres *</label>
            <input type="text" name="nombres" class="form-control" maxlength="100" required
                   pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s.'\-]+"
                   title="Solo letras"
                   value="<?= e($d['nombres']) ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Apellidos *</label>
            <input type="text" name="apellidos" class="form-control" maxlength="100" required
                   pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s.'\-]+"
                   title="Solo letras"
                   value="<?= e($d['apellidos']) ?>">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Cargo *</label>
        <select name="cargo" class="form-select" required>
            <option value="">-- Seleccione --</option>
            <?php foreach (cargos_empleado() as $cargo): ?>
                <option value="<?= e($cargo) ?>" <?= $d['cargo'] === $cargo ? 'selected' : '' ?>>
                    <?= e($cargo) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button class="btn btn-primary"><?= e($textoBoton) ?></button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>