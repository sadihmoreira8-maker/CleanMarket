<?php
require "../config/db.php";
require "../includes/funciones.php";

$errores = [];
$d = [
    'cedula' => '', 'nombres' => '', 'apellidos' => '',
    'telefono' => '', 'direccion' => '', 'correo' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'cedula'    => trim($_POST['cedula'] ?? ''),
        'nombres'   => trim($_POST['nombres'] ?? ''),
        'apellidos' => trim($_POST['apellidos'] ?? ''),
        'telefono'  => trim($_POST['telefono'] ?? ''),
        'direccion' => trim($_POST['direccion'] ?? ''),
        'correo'    => trim($_POST['correo'] ?? ''),
    ];
    $errores = validar_cliente($d);

    if (!$errores) {
        try {
            $sql = "INSERT INTO clientes (cedula, nombres, apellidos, telefono, direccion, correo)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([
                $d['cedula'], $d['nombres'], $d['apellidos'],
                $d['telefono'] ?: null, $d['direccion'] ?: null, $d['correo'] ?: null,
            ]);
            header("Location: index.php?msg=" . urlencode("Cliente creado correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Ya existe un cliente con esa cédula.";
            } else {
                $errores[] = "Error al guardar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Nuevo cliente</h2>
<?php
$textoBoton = "Guardar";
require "_form.php";
require "../includes/footer.php";
?>