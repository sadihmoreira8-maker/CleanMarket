<?php
require "../config/db.php";
require "../includes/funciones.php";
require "../includes/header.php";

$buscar = trim($_GET['q'] ?? '');

if ($buscar !== '') {
    $sql = "SELECT * FROM proveedores
            WHERE ruc LIKE ? OR nombre LIKE ?
            ORDER BY id_proveedor";
    $like = "%$buscar%";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$like, $like]);
    $proveedores = $stmt->fetchAll();
} else {
    $proveedores = $pdo->query("SELECT * FROM proveedores ORDER BY id_proveedor")->fetchAll();
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Proveedores</h2>
    <a href="crear.php" class="btn btn-success">+ Nuevo proveedor</a>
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
               placeholder="Buscar por RUC o nombre"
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
            <th>ID</th><th>RUC</th><th>Nombre</th><th>Teléfono</th>
            <th>Correo</th><th>Dirección</th>
            <th style="width:190px">Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($proveedores as $p): ?>
        <tr>
            <td><?= $p['id_proveedor'] ?></td>
            <td><?= e($p['ruc']) ?></td>
            <td><?= e($p['nombre']) ?></td>
            <td><?= e($p['telefono']) ?></td>
            <td><?= e($p['correo']) ?></td>
            <td><?= e($p['direccion']) ?></td>
            <td>
                <a href="editar.php?id=<?= $p['id_proveedor'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <form action="eliminar.php" method="post" class="d-inline"
                      onsubmit="return confirm('¿Eliminar este proveedor?');">
                    <input type="hidden" name="id" value="<?= $p['id_proveedor'] ?>">
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$proveedores): ?>
        <tr><td colspan="7" class="text-center text-muted">No se encontraron proveedores.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<p class="text-muted">Total mostrado: <?= count($proveedores) ?></p>
<?php require "../includes/footer.php"; ?>