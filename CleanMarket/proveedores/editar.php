<?php
require "../config/db.php";
require "../includes/funciones.php";

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM proveedores WHERE id_proveedor = ?");
$stmt->execute([$id]);
$prov = $stmt->fetch();

if (!$prov) {
    header("Location: index.php?error=" . urlencode("El proveedor no existe."));
    exit;
}

$errores = [];
$d = [
    'ruc'       => $prov['ruc'],
    'nombre'    => $prov['nombre'],
    'telefono'  => $prov['telefono'] ?? '',
    'direccion' => $prov['direccion'] ?? '',
    'correo'    => $prov['correo'] ?? '',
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
            $sql = "UPDATE proveedores SET ruc=?, nombre=?, telefono=?, direccion=?, correo=?
                    WHERE id_proveedor=?";
            $pdo->prepare($sql)->execute([
                $d['ruc'], $d['nombre'],
                $d['telefono'] ?: null, $d['direccion'] ?: null, $d['correo'] ?: null,
                $id,
            ]);
            header("Location: index.php?msg=" . urlencode("Proveedor actualizado correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Ya existe otro proveedor con ese RUC.";
            } else {
                $errores[] = "Error al actualizar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Editar proveedor</h2>
<?php
$textoBoton = "Actualizar";
require "_form.php";
require "../includes/footer.php";
?>