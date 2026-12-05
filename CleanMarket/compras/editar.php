<?php
require "../config/db.php";
require "../includes/funciones.php";

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM compras WHERE id_compra = ?");
$stmt->execute([$id]);
$compra = $stmt->fetch();

if (!$compra) {
    header("Location: index.php?error=" . urlencode("La compra no existe."));
    exit;
}

$proveedores = $pdo->query("SELECT id_proveedor, ruc, nombre FROM proveedores ORDER BY nombre")->fetchAll();
$empleados   = $pdo->query("SELECT id_empleado, nombres, apellidos, cargo FROM empleados ORDER BY apellidos, nombres")->fetchAll();

$errores = [];
$d = [
    'id_proveedor' => $compra['id_proveedor'],
    'id_empleado'  => $compra['id_empleado'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'id_proveedor' => (int)($_POST['id_proveedor'] ?? 0),
        'id_empleado'  => (int)($_POST['id_empleado'] ?? 0),
    ];
    $errores = validar_cabecera_compra($d);

    if (!$errores) {
        try {
            $pdo->prepare("UPDATE compras SET id_proveedor=?, id_empleado=? WHERE id_compra=?")
                ->execute([$d['id_proveedor'], $d['id_empleado'], $id]);
            header("Location: index.php?msg=" . urlencode("Compra actualizada correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Proveedor o empleado no válido.";
            } else {
                $errores[] = "Error al actualizar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Editar compra N.º <?= $id ?></h2>
<p class="text-muted">Solo se pueden modificar los datos de cabecera. Las líneas y el total no se editan para no alterar el stock ni el historial.</p>

<?php foreach ($errores as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="mt-3" style="max-width:600px">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="mb-3">
        <label class="form-label">Proveedor *</label>
        <select name="id_proveedor" class="form-select" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($proveedores as $pr): ?>
                <option value="<?= $pr['id_proveedor'] ?>" <?= $d['id_proveedor'] == $pr['id_proveedor'] ? 'selected' : '' ?>>
                    <?= e($pr['nombre'] . ' (' . $pr['ruc'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Empleado *</label>
        <select name="id_empleado" class="form-select" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($empleados as $emp): ?>
                <option value="<?= $emp['id_empleado'] ?>" <?= $d['id_empleado'] == $emp['id_empleado'] ? 'selected' : '' ?>>
                    <?= e($emp['apellidos'] . ' ' . $emp['nombres'] . ' - ' . $emp['cargo']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button class="btn btn-primary">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php require "../includes/footer.php"; ?>