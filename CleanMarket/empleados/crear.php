<?php
require "../config/db.php";
require "../includes/funciones.php";

$errores = [];
$d = [
    'cedula' => '', 'nombres' => '', 'apellidos' => '', 'cargo' => '', 'telefono' => '',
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
            $sql = "INSERT INTO empleados (cedula, nombres, apellidos, cargo, telefono)
                    VALUES (?, ?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([
                $d['cedula'], $d['nombres'], $d['apellidos'], $d['cargo'],
                $d['telefono'] ?: null,
            ]);
            header("Location: index.php?msg=" . urlencode("Empleado creado correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Ya existe un empleado con esa cédula.";
            } else {
                $errores[] = "Error al guardar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Nuevo empleado</h2>
<?php
$textoBoton = "Guardar";
require "_form.php";
require "../includes/footer.php";
?>