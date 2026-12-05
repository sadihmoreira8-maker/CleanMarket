<?php
require "../config/db.php";
require "../includes/funciones.php";

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
$stmt->execute([$id]);
$cli = $stmt->fetch();

if (!$cli) {
    header("Location: index.php?error=" . urlencode("El cliente no existe."));
    exit;
}

$errores = [];
$d = [
    'cedula'    => $cli['cedula'],
    'nombres'   => $cli['nombres'],
    'apellidos' => $cli['apellidos'],
    'telefono'  => $cli['telefono'] ?? '',
    'direccion' => $cli['direccion'] ?? '',
    'correo'    => $cli['correo'] ?? '',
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
            $sql = "UPDATE clientes SET cedula=?, nombres=?, apellidos=?,
                    telefono=?, direccion=?, correo=? WHERE id_cliente=?";
            $pdo->prepare($sql)->execute([
                $d['cedula'], $d['nombres'], $d['apellidos'],
                $d['telefono'] ?: null, $d['direccion'] ?: null, $d['correo'] ?: null,
                $id,
            ]);
            header("Location: index.php?msg=" . urlencode("Cliente actualizado correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Ya existe otro cliente con esa cédula.";
            } else {
                $errores[] = "Error al actualizar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Editar cliente</h2>
<?php
$textoBoton = "Actualizar";
require "_form.php";
require "../includes/footer.php";
?>