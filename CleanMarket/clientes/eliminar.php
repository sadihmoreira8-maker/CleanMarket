<?php
require "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

try {
    $pdo->prepare("DELETE FROM clientes WHERE id_cliente = ?")->execute([$id]);
    header("Location: index.php?msg=" . urlencode("Cliente eliminado."));
} catch (PDOException $ex) {
    if ($ex->getCode() == 23000) {
        $m = "No se puede eliminar: el cliente tiene ventas registradas.";
    } else {
        $m = "Error al eliminar.";
    }
    header("Location: index.php?error=" . urlencode($m));
}
exit;