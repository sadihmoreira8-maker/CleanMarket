<?php
require "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

try {
    $pdo->prepare("DELETE FROM productos WHERE id_producto = ?")->execute([$id]);
    header("Location: index.php?msg=" . urlencode("Producto eliminado."));
} catch (PDOException $ex) {
    if ($ex->getCode() == 23000) {
        $m = "No se puede eliminar: el producto tiene ventas o compras registradas. Edítalo y desmarca \"Producto activo\" para inactivarlo.";
    } else {
        $m = "Error al eliminar.";
    }
    header("Location: index.php?error=" . urlencode($m));
}
exit;