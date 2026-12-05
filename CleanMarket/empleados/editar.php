<?php
require "../config/db.php";
require "../includes/funciones.php";

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM empleados WHERE id_empleado = ?");
$stmt->execute([$id]);
$emp = $stmt->fetch();

if (!$emp) {
    header("Location: index.php?error=" . urlencode("El empleado no existe."));
    exit;
}

$errores = [];
$d = [
    'cedula'    => $emp['cedula'],
    'nombres'   => $emp['nombres'],
    'apellidos' => $emp['apellidos'],
    'cargo'     => $emp['cargo'],
    'telefono'  => $emp['telefono'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'cedula'    => trim($_POST['cedula'] ?? ''),
        'nombres'   => trim($_POST['nombres'] ?? ''),
        'apellidos' => trim($_POST['apellidos'] ?? ''),
        'cargo'     => trim($_POST['cargo'] ?? ''),
        'telefono'  => trim($_POST['telefono'] ?? ''),
    ];
    $errores = validar_empleado($d);

    if (!$errores) {
        try {
            $sql = "UPDATE empleados SET cedula=?, nombres=?, apellidos=?, cargo=?, telefono=?
                    WHERE id_empleado=?";
            $pdo->prepare($sql)->execute([
                $d['cedula'], $d['nombres'], $d['apellidos'], $d['cargo'],
                $d['telefono'] ?: null,
                $id,
            ]);
            header("Location: index.php?msg=" . urlencode("Empleado actualizado correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Ya existe otro empleado con esa cédula.";
            } else {
                $errores[] = "Error al actualizar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Editar empleado</h2>
<?php
$textoBoton = "Actualizar";
require "_form.php";
require "../includes/footer.php";
?>