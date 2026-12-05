<?php
require "../config/db.php";
require "../includes/funciones.php";

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM categorias WHERE id_categoria = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if (!$cat) {
    header("Location: index.php?error=" . urlencode("La categoría no existe."));
    exit;
}

$errores = [];
$nombre      = $cat['nombre'];
$descripcion = $cat['descripcion'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre      = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $errores     = validar_categoria($nombre, $descripcion);

    if (!$errores) {
        try {
            $sql = "UPDATE categorias SET nombre = ?, descripcion = ? WHERE id_categoria = ?";
            $pdo->prepare($sql)->execute([$nombre, $descripcion ?: null, $id]);
            header("Location: index.php?msg=" . urlencode("Categoría actualizada correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Ya existe otra categoría con ese nombre.";
            } else {
                $errores[] = "Error al actualizar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Editar categoría</h2>

<?php foreach ($errores as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="mt-3" style="max-width:500px">
    <input type="hidden" name="id" value="<?= $id ?>">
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
    <button class="btn btn-primary">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php require "../includes/footer.php"; ?>