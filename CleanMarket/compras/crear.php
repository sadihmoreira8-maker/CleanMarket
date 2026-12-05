<?php
require "../config/db.php";
require "../includes/funciones.php";

$proveedores = $pdo->query("SELECT id_proveedor, ruc, nombre FROM proveedores ORDER BY nombre")->fetchAll();
$empleados   = $pdo->query(
    "SELECT id_empleado, nombres, apellidos, cargo
     FROM empleados
     WHERE cargo IN ('Bodeguero', 'Administrador')
     ORDER BY apellidos, nombres"
)->fetchAll();
$productos   = $pdo->query("SELECT id_producto, codigo, nombre, precio_compra, stock FROM productos WHERE estado = 1 ORDER BY nombre")->fetchAll();

$errores = [];
$d = ['id_proveedor' => 0, 'id_empleado' => 0];
$lineas = [['id_producto' => 0, 'cantidad' => 1, 'precio' => '']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'id_proveedor' => (int)($_POST['id_proveedor'] ?? 0),
        'id_empleado'  => (int)($_POST['id_empleado'] ?? 0),
    ];

    $ids     = $_POST['id_producto'] ?? [];
    $cants   = $_POST['cantidad'] ?? [];
    $precios = $_POST['precio_unitario'] ?? [];
    $lineas  = [];
    if (is_array($ids) && is_array($cants) && is_array($precios)) {
        foreach ($ids as $i => $idp) {
            $lineas[] = [
                'id_producto' => (int)$idp,
                'cantidad'    => trim($cants[$i] ?? ''),
                'precio'      => trim($precios[$i] ?? ''),
            ];
        }
    }

    $errores = validar_compra($d, $lineas);

    if (!$errores) {
        try {
            $pdo->beginTransaction();

            // Verificar que cada producto exista y esté activo
            $stmtProd = $pdo->prepare("SELECT nombre, estado FROM productos WHERE id_producto = ?");
            $total = 0;
            foreach ($lineas as $l) {
                $stmtProd->execute([$l['id_producto']]);
                $p = $stmtProd->fetch();
                if (!$p || !$p['estado']) {
                    throw new RuntimeException("Uno de los productos seleccionados no está disponible.");
                }
                $total += round((int)$l['cantidad'] * (float)$l['precio'], 2);
            }

            // Insertar la compra (la fecha se pone sola)
            $pdo->prepare("INSERT INTO compras (id_proveedor, id_empleado, total) VALUES (?, ?, ?)")
                ->execute([$d['id_proveedor'], $d['id_empleado'], round($total, 2)]);
            $idCompra = (int)$pdo->lastInsertId();

            // Insertar líneas y SUMAR stock
            $insDet = $pdo->prepare(
                "INSERT INTO detalle_compras (id_compra, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)"
            );
            $updStock = $pdo->prepare("UPDATE productos SET stock = stock + ? WHERE id_producto = ?");
            foreach ($lineas as $l) {
                $insDet->execute([$idCompra, $l['id_producto'], (int)$l['cantidad'], round((float)$l['precio'], 2)]);
                $updStock->execute([(int)$l['cantidad'], $l['id_producto']]);
            }

            $pdo->commit();
            header("Location: ver.php?id=$idCompra&msg=" . urlencode("Compra registrada correctamente."));
            exit;

        } catch (RuntimeException $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errores[] = $ex->getMessage();
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            if ($ex->getCode() == 23000) {
                $errores[] = "No se pudo guardar: proveedor, empleado o producto no válido.";
            } else {
                $errores[] = "Error al guardar la compra: " . $ex->getMessage();
            }
        }
    }
}

// Dibuja las opciones del selector de productos
function opciones_productos($productos, $seleccionado) {
    $html = '<option value="">-- Seleccione --</option>';
    foreach ($productos as $p) {
        $sel = ((int)$seleccionado === (int)$p['id_producto']) ? ' selected' : '';
        $html .= '<option value="' . $p['id_producto'] . '"'
               . ' data-precio="' . $p['precio_compra'] . '"'
               . ' data-stock="' . $p['stock'] . '"' . $sel . '>'
               . e($p['codigo'] . ' - ' . $p['nombre']) . '</option>';
    }
    return $html;
}

require "../includes/header.php";
?>
<h2>Nueva compra</h2>

<?php foreach ($errores as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="mt-3">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Proveedor *</label>
            <select name="id_proveedor" class="form-select" required>
                <option value="">-- Seleccione --</option>
                <?php foreach ($proveedores as $pr): ?>
                    <option value="<?= $pr['id_proveedor'] ?>" <?= $d['id_proveedor'] == $pr['id_proveedor'] ? 'selected' : '' ?>>
                        <?= e($pr['nombre'] . ' (' . $pr['ruc'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Empleado *</label>
            <select name="id_empleado" class="form-select" required>
                <option value="">-- Seleccione --</option>
                <?php foreach ($empleados as $emp): ?>
                    <option value="<?= $emp['id_empleado'] ?>" <?= $d['id_empleado'] == $emp['id_empleado'] ? 'selected' : '' ?>>
                        <?= e($emp['apellidos'] . ' ' . $emp['nombres'] . ' - ' . $emp['cargo']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <h5 class="mt-2">Productos</h5>
    <div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>Producto</th><th style="width:100px">Stock actual</th>
                <th style="width:140px">Precio unitario</th><th style="width:120px">Cantidad</th>
                <th style="width:120px">Subtotal</th><th style="width:60px"></th>
            </tr>
        </thead>
        <tbody id="lineas">
        <?php foreach ($lineas as $l): ?>
            <tr>
                <td>
                    <select name="id_producto[]" class="form-select" required>
                        <?= opciones_productos($productos, $l['id_producto']) ?>
                    </select>
                </td>
                <td class="stock">-</td>
                <td><input type="number" name="precio_unitario[]" class="form-control" min="0.01" step="0.01" required
                           value="<?= e($l['precio']) ?>"></td>
                <td><input type="number" name="cantidad[]" class="form-control" min="1" max="100000" step="1" required
                           value="<?= e($l['cantidad']) ?>"></td>
                <td class="subtotal">$0.00</td>
                <td><button type="button" class="btn btn-sm btn-outline-danger quitar">X</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-end"><strong>TOTAL</strong></td>
                <td colspan="2"><strong id="total">$0.00</strong></td>
            </tr>
        </tfoot>
    </table>
    </div>

    <button type="button" id="agregar" class="btn btn-outline-primary mb-3">+ Agregar producto</button>
    <br>
    <button class="btn btn-primary">Guardar compra</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<template id="fila-modelo">
    <tr>
        <td>
            <select name="id_producto[]" class="form-select" required>
                <?= opciones_productos($productos, 0) ?>
            </select>
        </td>
        <td class="stock">-</td>
        <td><input type="number" name="precio_unitario[]" class="form-control" min="0.01" step="0.01" required></td>
        <td><input type="number" name="cantidad[]" class="form-control" min="1" max="100000" step="1" required value="1"></td>
        <td class="subtotal">$0.00</td>
        <td><button type="button" class="btn btn-sm btn-outline-danger quitar">X</button></td>
    </tr>
</template>

<script>
const cuerpo = document.getElementById('lineas');
const modelo = document.getElementById('fila-modelo');

function recalcular() {
    let total = 0;
    cuerpo.querySelectorAll('tr').forEach(function (tr) {
        const sel    = tr.querySelector('select');
        const opt    = sel.options[sel.selectedIndex];
        const precio = parseFloat(tr.querySelector('input[name="precio_unitario[]"]').value) || 0;
        const cant   = parseInt(tr.querySelector('input[name="cantidad[]"]').value) || 0;
        const sub    = precio * cant;

        tr.querySelector('.stock').textContent    = opt.dataset.stock !== undefined ? opt.dataset.stock : '-';
        tr.querySelector('.subtotal').textContent = '$' + sub.toFixed(2);
        total += sub;
    });
    document.getElementById('total').textContent = '$' + total.toFixed(2);
}

document.getElementById('agregar').addEventListener('click', function () {
    cuerpo.appendChild(modelo.content.cloneNode(true));
    recalcular();
});

cuerpo.addEventListener('click', function (ev) {
    if (ev.target.classList.contains('quitar')) {
        if (cuerpo.querySelectorAll('tr').length > 1) {
            ev.target.closest('tr').remove();
            recalcular();
        }
    }
});

// Al elegir un producto, se propone su precio de compra actual (editable)
cuerpo.addEventListener('change', function (ev) {
    if (ev.target.tagName === 'SELECT') {
        const opt = ev.target.options[ev.target.selectedIndex];
        const campoPrecio = ev.target.closest('tr').querySelector('input[name="precio_unitario[]"]');
        if (opt.dataset.precio !== undefined) {
            campoPrecio.value = parseFloat(opt.dataset.precio).toFixed(2);
        }
    }
    recalcular();
});
cuerpo.addEventListener('input', recalcular);
recalcular();
</script>
<?php require "../includes/footer.php"; ?>