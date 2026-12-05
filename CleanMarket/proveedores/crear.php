<?php
require "../config/db.php";
require "../includes/funciones.php";

$errores = [];
$d = [
    'ruc' => '', 'nombre' => '', 'telefono' => '', 'direccion' => '', 'correo' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'ruc'       => trim($_POST['ruc'] ?? ''),
        'nombre'    => trim($_POST['nombre'] ?? ''),
        'telefono'  => trim($_POST['telefono'] ?? ''),
        'direccion' => trim($_POST['direccion'] ?? ''),
        'correo'    => trim($_POST['correo'] ?? ''),
    ];
    $errores = validar_proveedor($d);

    if (!$errores) {
        try {
            $sql = "INSERT INTO proveedores (ruc, nombre, telefono, direccion, correo)
                    VALUES (?, ?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([
                $d['ruc'], $d['nombre'],
                $d['telefono'] ?: null, $d['direccion'] ?: null, $d['correo'] ?: null,
            ]);
            header("Location: index.php?msg=" . urlencode("Proveedor creado correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Ya existe un proveedor con ese RUC.";
            } else {
                $errores[] = "Error al guardar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Nuevo proveedor</h2>
<?php
$textoBoton = "Guardar";
require "_form.php";
require "../includes/footer.php";
?>