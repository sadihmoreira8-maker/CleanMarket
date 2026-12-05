<?php
require "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

try {
    $pdo->beginTransaction();

    // Devolver al stock lo que se había vendido
    $stmt = $pdo->prepare("SELECT id_producto, cantidad FROM detalle_ventas WHERE id_venta = ?");
    $stmt->execute([$id]);
    $upd = $pdo->prepare("UPDATE productos SET stock = stock + ? WHERE id_producto = ?");
    foreach ($stmt->fetchAll() as $l) {
        $upd->execute([$l['cantidad'], $l['id_producto']]);
    }

    // Borrar primero las líneas y luego la venta
    $pdo->prepare("DELETE FROM detalle_ventas WHERE id_venta = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM ventas WHERE id_venta = ?")->execute([$id]);

    $pdo->commit();
    header("Location: index.php?msg=" . urlencode("Venta eliminada y stock devuelto."));
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    header("Location: index.php?error=" . urlencode("No se pudo eliminar la venta."));
}
exit;