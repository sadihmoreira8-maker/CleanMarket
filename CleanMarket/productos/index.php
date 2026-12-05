<?php
require "../config/db.php";
require "../includes/funciones.php";
require "../includes/header.php";

$sql = "SELECT p.*, c.nombre AS categoria
        FROM productos p
        JOIN categorias c ON c.id_categoria = p.id_categoria
        ORDER BY p.id_producto";
$productos = $pdo->query($sql)->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Productos</h2>
    <a href="crear.php" class="btn btn-success">+ Nuevo producto</a>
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

<div class="table-responsive">
<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th><th>Código</th><th>Nombre</th><th>Categoría</th>
            <th>P. compra</th><th>P. venta</th><th>Stock</th><th>Estado</th>
            <th style="width:190px">Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($productos as $p): ?>
        <tr>
            <td><?= $p['id_producto'] ?></td>
            <td><?= e($p['codigo']) ?></td>
            <td><?= e($p['nombre']) ?></td>
            <td><?= e($p['categoria']) ?></td>
            <td>$<?= number_format($p['precio_compra'], 2) ?></td>
            <td>$<?= number_format($p['precio_venta'], 2) ?></td>
            <td>
                <?= $p['stock'] ?>
                <?php if ($p['stock'] <= $p['stock_minimo']): ?>
                    <span class="badge bg-danger">Bajo</span>
                <?php endif; ?>
            </td>
            <td>
                <?php if ($p['estado']): ?>
                    <span class="badge bg-success">Activo</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Inactivo</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="editar.php?id=<?= $p['id_producto'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <form action="eliminar.php" method="post" class="d-inline"
                      onsubmit="return confirm('¿Eliminar este producto?');">
                    <input type="hidden" name="id" value="<?= $p['id_producto'] ?>">
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require "../includes/footer.php"; ?>