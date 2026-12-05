<?php
require "../config/db.php";
require "../includes/funciones.php";
require "../includes/header.php";

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id_categoria")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Categorías</h2>
    <a href="crear.php" class="btn btn-success">+ Nueva categoría</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= e($_GET['msg']) ?></div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= e($_GET['error']) ?></div>
<?php endif; ?>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr><th>ID</th><th>Nombre</th><th>Descripción</th><th style="width:200px">Acciones</th></tr>
    </thead>
    <tbody>
    <?php foreach ($categorias as $c): ?>
        <tr>
            <td><?= $c['id_categoria'] ?></td>
            <td><?= e($c['nombre']) ?></td>
            <td><?= e($c['descripcion']) ?></td>
            <td>
                <a href="editar.php?id=<?= $c['id_categoria'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <form action="eliminar.php" method="post" class="d-inline"
                      onsubmit="return confirm('¿Eliminar esta categoría?');">
                    <input type="hidden" name="id" value="<?= $c['id_categoria'] ?>">
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require "../includes/footer.php"; ?>