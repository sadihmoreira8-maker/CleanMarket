<?php
require "../config/db.php";
require "../includes/funciones.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT v.*, c.nombres AS c_nombres, c.apellidos AS c_apellidos, c.cedula,
            e.nombres AS e_nombres, e.apellidos AS e_apellidos
     FROM ventas v
     JOIN clientes c ON c.id_cliente = v.id_cliente
     JOIN empleados e ON e.id_empleado = v.id_empleado
     WHERE v.id_venta = ?"
);
$stmt->execute([$id]);
$v = $stmt->fetch();

if (!$v) {
    header("Location: index.php?error=" . urlencode("La venta no existe."));
    exit;
}

$stmt = $pdo->prepare(
    "SELECT d.*, p.codigo, p.nombre
     FROM detalle_ventas d
     JOIN productos p ON p.id_producto = d.id_producto
     WHERE d.id_venta = ?
     ORDER BY d.id_detalle_venta"
);
$stmt->execute([$id]);
$detalle = $stmt->fetchAll();

require "../includes/header.php";
?>
<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Venta N.º <?= $v['id_venta'] ?></h2>
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
</div>

<div class="row mb-3">
    <div class="col-md-3"><strong>Fecha:</strong><br><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></div>
    <div class="col-md-3"><strong>Cliente:</strong><br><?= e($v['c_nombres'] . ' ' . $v['c_apellidos']) ?> (<?= e($v['cedula']) ?>)</div>
    <div class="col-md-3"><strong>Empleado:</strong><br><?= e($v['e_nombres'] . ' ' . $v['e_apellidos']) ?></div>
    <div class="col-md-3"><strong>Método de pago:</strong><br><?= e($v['metodo_pago']) ?></div>
</div>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr><th>Código</th><th>Producto</th><th>Cantidad</th><th>Precio unit.</th><th>Subtotal</th></tr>
    </thead>
    <tbody>
    <?php foreach ($detalle as $l): ?>
        <tr>
            <td><?= e($l['codigo']) ?></td>
            <td><?= e($l['nombre']) ?></td>
            <td><?= $l['cantidad'] ?></td>
            <td>$<?= number_format($l['precio_unitario'], 2) ?></td>
            <td>$<?= number_format($l['subtotal'], 2) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$detalle): ?>
        <tr><td colspan="5" class="text-center text-muted">Esta venta no tiene líneas de detalle registradas.</td></tr>
    <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" class="text-end"><strong>TOTAL</strong></td>
            <td><strong>$<?= number_format($v['total'], 2) ?></strong></td>
        </tr>
    </tfoot>
</table>
<?php require "../includes/footer.php"; ?>