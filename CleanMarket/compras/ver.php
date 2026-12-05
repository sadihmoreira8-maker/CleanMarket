<?php
require "../config/db.php";
require "../includes/funciones.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT c.*, p.nombre AS proveedor, p.ruc,
            e.nombres AS e_nombres, e.apellidos AS e_apellidos
     FROM compras c
     JOIN proveedores p ON p.id_proveedor = c.id_proveedor
     JOIN empleados e ON e.id_empleado = c.id_empleado
     WHERE c.id_compra = ?"
);
$stmt->execute([$id]);
$c = $stmt->fetch();

if (!$c) {
    header("Location: index.php?error=" . urlencode("La compra no existe."));
    exit;
}

$stmt = $pdo->prepare(
    "SELECT d.*, p.codigo, p.nombre
     FROM detalle_compras d
     JOIN productos p ON p.id_producto = d.id_producto
     WHERE d.id_compra = ?
     ORDER BY d.id_detalle_compra"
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
    <h2>Compra N.º <?= $c['id_compra'] ?></h2>
    <a href="index.php" class="btn btn-secondary">Volver al listado</a>
</div>

<div class="row mb-3">
    <div class="col-md-4"><strong>Fecha:</strong><br><?= date('d/m/Y H:i', strtotime($c['fecha'])) ?></div>
    <div class="col-md-4"><strong>Proveedor:</strong><br><?= e($c['proveedor']) ?> (<?= e($c['ruc']) ?>)</div>
    <div class="col-md-4"><strong>Empleado:</strong><br><?= e($c['e_nombres'] . ' ' . $c['e_apellidos']) ?></div>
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
        <tr><td colspan="5" class="text-center text-muted">Esta compra no tiene líneas de detalle registradas.</td></tr>
    <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" class="text-end"><strong>TOTAL</strong></td>
            <td><strong>$<?= number_format($c['total'], 2) ?></strong></td>
        </tr>
    </tfoot>
</table>
<?php require "../includes/footer.php"; ?>