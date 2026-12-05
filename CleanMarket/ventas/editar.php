<?php
require "../config/db.php";
require "../includes/funciones.php";

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM ventas WHERE id_venta = ?");
$stmt->execute([$id]);
$venta = $stmt->fetch();

if (!$venta) {
    header("Location: index.php?error=" . urlencode("La venta no existe."));
    exit;
}

$clientes  = $pdo->query("SELECT id_cliente, cedula, nombres, apellidos FROM clientes ORDER BY apellidos, nombres")->fetchAll();
$empleados = $pdo->query("SELECT id_empleado, nombres, apellidos, cargo FROM empleados ORDER BY apellidos, nombres")->fetchAll();

$errores = [];
$d = [
    'id_cliente'  => $venta['id_cliente'],
    'id_empleado' => $venta['id_empleado'],
    'metodo_pago' => $venta['metodo_pago'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'id_cliente'  => (int)($_POST['id_cliente'] ?? 0),
        'id_empleado' => (int)($_POST['id_empleado'] ?? 0),
        'metodo_pago' => trim($_POST['metodo_pago'] ?? ''),
    ];
    $errores = validar_cabecera_venta($d);

    if (!$errores) {
        try {
            $pdo->prepare("UPDATE ventas SET id_cliente=?, id_empleado=?, metodo_pago=? WHERE id_venta=?")
                ->execute([$d['id_cliente'], $d['id_empleado'], $d['metodo_pago'], $id]);
            header("Location: index.php?msg=" . urlencode("Venta actualizada correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Cliente o empleado no válido.";
            } else {
                $errores[] = "Error al actualizar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Editar venta N.º <?= $id ?></h2>
<p class="text-muted">Solo se pueden modificar los datos de cabecera. Las líneas y el total no se editan para no alterar el stock ni el historial.</p>

<?php foreach ($errores as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" class="mt-3" style="max-width:600px">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="mb-3">
        <label class="form-label">Cliente *</label>
        <select name="id_cliente" class="form-select" required>
            <option value="">-- Seleccione --</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id_cliente'] ?>" <?= $d['id_cliente'] == $c['id_cliente'] ? 'selected' : '' ?>>
                    <?= e($c['apellidos'] . ' ' . $c['nombres'] . ' (' . $c['cedula'] . ')') ?>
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

    <div class="mb-3">
        <label class="form-label">Método de pago *</label>
        <select name="metodo_pago" class="form-select" required>
            <option value="">-- Seleccione --</option>
            <?php foreach (metodos_pago() as $m): ?>
                <option value="<?= e($m) ?>" <?= $d['metodo_pago'] === $m ? 'selected' : '' ?>><?= e($m) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <button class="btn btn-primary">Actualizar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php require "../includes/footer.php"; ?>