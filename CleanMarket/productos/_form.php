<?php foreach ($errores as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="mt-3" style="max-width:700px">
    <?php if (!empty($id)): ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Código *</label>
            <input type="text" name="codigo" class="form-control" maxlength="30" required
                   value="<?= e($d['codigo']) ?>">
        </div>
        <div class="col-md-8 mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" name="nombre" class="form-control" maxlength="150" required
                   value="<?= e($d['nombre']) ?>">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <input type="text" name="descripcion" class="form-control" maxlength="255"
               value="<?= e($d['descripcion']) ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Categoría *</label>
        <select name="id_categoria" class="form-select" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= $c['id_categoria'] ?>"
                    <?= $d['id_categoria'] == $c['id_categoria'] ? 'selected' : '' ?>>
                    <?= e($c['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Precio de compra *</label>
            <input type="number" name="precio_compra" class="form-control"
                   step="0.01" min="0" required value="<?= e($d['precio_compra']) ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Precio de venta *</label>
            <input type="number" name="precio_venta" class="form-control"
                   step="0.01" min="0.01" required value="<?= e($d['precio_venta']) ?>">
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Stock *</label>
            <input type="number" name="stock" class="form-control"
                   step="1" min="0" required value="<?= e($d['stock']) ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Stock mínimo *</label>
            <input type="number" name="stock_minimo" class="form-control"
                   step="1" min="0" required value="<?= e($d['stock_minimo']) ?>">
        </div>
    </div>

    <div class="form-check mb-3">
        <input type="checkbox" name="estado" id="estado" class="form-check-input" value="1"
               <?= $d['estado'] ? 'checked' : '' ?>>
        <label for="estado" class="form-check-label">Producto activo</label>
    </div>

    <button class="btn btn-primary"><?= e($textoBoton) ?></button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>