<?php
require "../config/db.php";
require "../includes/funciones.php";

$errores = [];
$nombre = $descripcion = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $errores     = validar_categoria($nombre, $descripcion);

    if (!$errores) {
        try {
            $sql = "INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)";
            $pdo->prepare($sql)->execute([$nombre, $descripcion ?: null]);
            header("Location: index.php?msg=" . urlencode("Categoría creada correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Ya existe una categoría con ese nombre.";
            } else {
                $errores[] = "Error al guardar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Nueva categoría</h2>

<?php foreach ($errores as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="mt-3" style="max-width:500px">
    <div class="mb-3">
        <label class="form-label">Nombre *</label>
        <input type="text" name="nombre" class="form-control" maxlength="100" required
               value="<?= e($nombre) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <input type="text" name="descripcion" class="form-control" maxlength="255"
               value="<?= e($descripcion) ?>">
    </div>
    <button class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php require "../includes/footer.php"; ?>