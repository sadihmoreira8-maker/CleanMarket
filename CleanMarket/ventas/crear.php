<?php
require "../config/db.php";
require "../includes/funciones.php";

$clientes  = $pdo->query("SELECT id_cliente, cedula, nombres, apellidos FROM clientes ORDER BY apellidos, nombres")->fetchAll();
$empleados = $pdo->query("SELECT id_empleado, nombres, apellidos, cargo FROM empleados ORDER BY apellidos, nombres")->fetchAll();
$productos = $pdo->query("SELECT id_producto, codigo, nombre, precio_venta, stock FROM productos WHERE estado = 1 AND stock > 0 ORDER BY nombre")->fetchAll();

$errores = [];
$d = ['id_cliente' => 0, 'id_empleado' => 0, 'metodo_pago' => ''];
$lineas = [['id_producto' => 0, 'cantidad' => 1]];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'id_cliente'  => (int)($_POST['id_cliente'] ?? 0),
        'id_empleado' => (int)($_POST['id_empleado'] ?? 0),
        'metodo_pago' => trim($_POST['metodo_pago'] ?? ''),
    ];

    $ids   = $_POST['id_producto'] ?? [];
    $cants = $_POST['cantidad'] ?? [];
    $lineas = [];
    if (is_array($ids) && is_array($cants)) {
        foreach ($ids as $i => $idp) {
            $lineas[] = [
                'id_producto' => (int)$idp,
                'cantidad'    => trim($cants[$i] ?? ''),
            ];
        }
    }

    $errores = validar_venta($d, $lineas);

    if (!$errores) {
        try {
            $pdo->beginTransaction();

            // Si el mismo producto aparece en varias líneas, se suman
            $items = [];
            foreach ($lineas as $l) {
                $idp = $l['id_producto'];
                $items[$idp] = ($items[$idp] ?? 0) + (int)$l['cantidad'];
            }

            // Bloquear los productos y verificar disponibilidad y stock
            $stmtProd = $pdo->prepare(
                "SELECT id_producto, nombre, precio_venta, stock, estado
                 FROM productos WHERE id_producto = ? FOR UPDATE"
            );
            $filas = [];
            $total = 0;
            foreach ($items as $idp => $cant) {
                $stmtProd->execute([$idp]);
                $p = $stmtProd->fetch();
                if (!$p || !$p['estado']) {
                    throw new RuntimeException("Uno de los productos seleccionados no está disponible.");
                }
                if ($cant > $p['stock']) {
                    throw new RuntimeException(
                        "Stock insuficiente de \"{$p['nombre']}\": disponible {$p['stock']}, solicitado $cant."
                    );
                }
                $filas[] = [$idp, $cant, $p['precio_venta']];
                $total  += $cant * $p['precio_venta'];
            }

            // Insertar la venta (la fecha se pone sola con CURRENT_TIMESTAMP)
            $pdo->prepare("INSERT INTO ventas (id_cliente, id_empleado, metodo_pago, total) VALUES (?, ?, ?, ?)")
                ->execute([$d['id_cliente'], $d['id_empleado'], $d['metodo_pago'], round($total, 2)]);
            $idVenta = (int)$pdo->lastInsertId();

            // Insertar líneas y descontar stock (subtotal lo calcula MySQL)
            $insDet = $pdo->prepare(
                "INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)"
            );
            $updStock = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");
            foreach ($filas as [$idp, $cant, $precio]) {
                $insDet->execute([$idVenta, $idp, $cant, $precio]);
                $updStock->execute([$cant, $idp]);
            }

            $pdo->commit();
            header("Location: ver.php?id=$idVenta&msg=" . urlencode("Venta registrada correctamente."));
            exit;

        } catch (RuntimeException $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errores[] = $ex->getMessage();
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            if ($ex->getCode() == 23000) {
                $errores[] = "No se pudo guardar: cliente, empleado o producto no válido.";
            } else {
                $errores[] = "Error al guardar la venta: " . $ex->getMessage();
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
               . ' data-precio="' . $p['precio_venta'] . '"'
               . ' data-stock="' . $p['stock'] . '"' . $sel . '>'
               . e($p['codigo'] . ' - ' . $p['nombre']) . '</option>';
    }
    return $html;
}

require "../includes/header.php";
?>
<h2>Nueva venta</h2>

<?php foreach ($errores as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="mt-3">
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Cliente *</label>
            <select name="id_cliente" class="form-select" required>
                <option value="">-- Seleccione --</option>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c['id_cliente'] ?>" <?= $d['id_cliente'] == $c['id_cliente'] ? 'selected' : '' ?>>
                        <?= e($c['apellidos'] . ' ' . $c['nombres'] . ' (' . $c['cedula'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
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
        <div class="col-md-4 mb-3">
            <label class="form-label">Método de pago *</label>
            <select name="metodo_pago" class="form-select" required>
                <option value="">-- Seleccione --</option>
                <?php foreach (metodos_pago() as $m): ?>
                    <option value="<?= e($m) ?>" <?= $d['metodo_pago'] === $m ? 'selected' : '' ?>><?= e($m) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <h5 class="mt-2">Productos</h5>
    <div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>Producto</th><th style="width:110px">Precio</th><th style="width:90px">Stock</th>
                <th style="width:120px">Cantidad</th><th style="width:120px">Subtotal</th><th style="width:60px"></th>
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
                <td class="precio">-</td>
                <td class="stock">-</td>
                <td><input type="number" name="cantidad[]" class="form-control" min="1" step="1" required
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
    <button class="btn btn-primary">Guardar venta</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<template id="fila-modelo">
    <tr>
        <td>
            <select name="id_producto[]" class="form-select" required>
                <?= opciones_productos($productos, 0) ?>
            </select>
        </td>
        <td class="precio">-</td>
        <td class="stock">-</td>
        <td><input type="number" name="cantidad[]" class="form-control" min="1" step="1" required value="1"></td>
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
        const sel   = tr.querySelector('select');
        const opt   = sel.options[sel.selectedIndex];
        const input = tr.querySelector('input[name="cantidad[]"]');
        const precio = parseFloat(opt.dataset.precio || 0);
        const stock  = opt.dataset.stock;
        const cant   = parseInt(input.value) || 0;
        const sub    = precio * cant;

        tr.querySelector('.precio').textContent   = precio ? '$' + precio.toFixed(2) : '-';
        tr.querySelector('.stock').textContent    = stock !== undefined ? stock : '-';
        tr.querySelector('.subtotal').textContent = '$' + sub.toFixed(2);
        if (stock !== undefined) { input.max = stock; } else { input.removeAttribute('max'); }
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

cuerpo.addEventListener('change', recalcular);
cuerpo.addEventListener('input', recalcular);
recalcular();
</script>
<?php require "../includes/footer.php"; ?>