<?php
require "../config/db.php";
require "../includes/funciones.php";
require "../includes/header.php";

$buscar = trim($_GET['q'] ?? '');

$sql = "SELECT c.*, p.nombre AS proveedor, e.nombres AS e_nombres, e.apellidos AS e_apellidos,
               (SELECT COUNT(*) FROM detalle_compras d WHERE d.id_compra = c.id_compra) AS lineas
        FROM compras c
        JOIN proveedores p ON p.id_proveedor = c.id_proveedor
        JOIN empleados e ON e.id_empleado = c.id_empleado";
$params = [];

if ($buscar !== '') {
    $sql .= " WHERE c.id_compra = ? OR p.nombre LIKE ? OR p.ruc LIKE ?";
    $like = "%$buscar%";
    $params = [(int)$buscar, $like, $like];
}
$sql .= " ORDER BY c.id_compra DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$compras = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Compras</h2>
    <a href="crear.php" class="btn btn-success">+ Nueva compra</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= e($_GET['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form method="get" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="q" class="form-control"
               placeholder="Buscar por N.º de compra, RUC o nombre del proveedor"
               value="<?= e($buscar) ?>">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">Buscar</button>
        <?php if ($buscar !== ''): ?>
            <a href="index.php" class="btn btn-outline-secondary">Limpiar</a>
        <?php endif; ?>
    </div>
</form>

<div class="table-responsive">
<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>N.º</th><th>Fecha</th><th>Proveedor</th><th>Empleado</th>
            <th>Líneas</th><th>Total</th>
            <th style="width:230px">Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($compras as $c): ?>
        <tr>
            <td><?= $c['id_compra'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($c['fecha'])) ?></td>
            <td><?= e($c['proveedor']) ?></td>
            <td><?= e($c['e_nombres'] . ' ' . $c['e_apellidos']) ?></td>
            <td><?= $c['lineas'] ?></td>
            <td>$<?= number_format($c['total'], 2) ?></td>
            <td>
                <a href="ver.php?id=<?= $c['id_compra'] ?>" class="btn btn-sm btn-info">Ver</a>
                <a href="editar.php?id=<?= $c['id_compra'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <form action="eliminar.php" method="post" class="d-inline"
                      onsubmit="return confirm('¿Eliminar esta compra? Se restará el stock que había sumado.');">
                    <input type="hidden" name="id" value="<?= $c['id_compra'] ?>">
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$compras): ?>
        <tr><td colspan="7" class="text-center text-muted">No se encontraron compras.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<p class="text-muted">Total mostrado: <?= count($compras) ?></p>
<?php require "../includes/footer.php"; ?>