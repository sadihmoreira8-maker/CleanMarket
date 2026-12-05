<?php
require "../config/db.php";
require "../includes/funciones.php";
require "../includes/header.php";

$buscar = trim($_GET['q'] ?? '');

if ($buscar !== '') {
    $sql = "SELECT * FROM clientes
            WHERE cedula LIKE ? OR nombres LIKE ? OR apellidos LIKE ?
            ORDER BY id_cliente";
    $like = "%$buscar%";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$like, $like, $like]);
    $clientes = $stmt->fetchAll();
} else {
    $clientes = $pdo->query("SELECT * FROM clientes ORDER BY id_cliente")->fetchAll();
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Clientes</h2>
    <a href="crear.php" class="btn btn-success">+ Nuevo cliente</a>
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
               placeholder="Buscar por cédula, nombres o apellidos"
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
            <th>ID</th><th>Cédula</th><th>Nombres</th><th>Apellidos</th>
            <th>Teléfono</th><th>Correo</th><th>Dirección</th>
            <th style="width:190px">Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($clientes as $c): ?>
        <tr>
            <td><?= $c['id_cliente'] ?></td>
            <td><?= e($c['cedula']) ?></td>
            <td><?= e($c['nombres']) ?></td>
            <td><?= e($c['apellidos']) ?></td>
            <td><?= e($c['telefono']) ?></td>
            <td><?= e($c['correo']) ?></td>
            <td><?= e($c['direccion']) ?></td>
            <td>
                <a href="editar.php?id=<?= $c['id_cliente'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <form action="eliminar.php" method="post" class="d-inline"
                      onsubmit="return confirm('¿Eliminar este cliente?');">
                    <input type="hidden" name="id" value="<?= $c['id_cliente'] ?>">
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$clientes): ?>
        <tr><td colspan="8" class="text-center text-muted">No se encontraron clientes.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<p class="text-muted">Total mostrado: <?= count($clientes) ?></p>
<?php require "../includes/footer.php"; ?>