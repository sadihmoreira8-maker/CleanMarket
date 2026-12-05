<?php
require "../config/db.php";
require "../includes/funciones.php";
require "../includes/header.php";

$buscar = trim($_GET['q'] ?? '');

if ($buscar !== '') {
    $sql = "SELECT * FROM empleados
            WHERE cedula LIKE ? OR nombres LIKE ? OR apellidos LIKE ? OR cargo LIKE ?
            ORDER BY id_empleado";
    $like = "%$buscar%";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$like, $like, $like, $like]);
    $empleados = $stmt->fetchAll();
} else {
    $empleados = $pdo->query("SELECT * FROM empleados ORDER BY id_empleado")->fetchAll();
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Empleados</h2>
    <a href="crear.php" class="btn btn-success">+ Nuevo empleado</a>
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
               placeholder="Buscar por cédula, nombre o cargo"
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
            <th>Cargo</th><th>Teléfono</th>
            <th style="width:190px">Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($empleados as $emp): ?>
        <tr>
            <td><?= $emp['id_empleado'] ?></td>
            <td><?= e($emp['cedula']) ?></td>
            <td><?= e($emp['nombres']) ?></td>
            <td><?= e($emp['apellidos']) ?></td>
            <td><?= e($emp['cargo']) ?></td>
            <td><?= e($emp['telefono']) ?></td>
            <td>
                <a href="editar.php?id=<?= $emp['id_empleado'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <form action="eliminar.php" method="post" class="d-inline"
                      onsubmit="return confirm('¿Eliminar este empleado?');">
                    <input type="hidden" name="id" value="<?= $emp['id_empleado'] ?>">
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$empleados): ?>
        <tr><td colspan="7" class="text-center text-muted">No se encontraron empleados.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
<p class="text-muted">Total mostrado: <?= count($empleados) ?></p>
<?php require "../includes/footer.php"; ?>