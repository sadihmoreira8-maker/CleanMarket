<?php
require "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("SELECT id_producto, SUM(cantidad) AS cantidad FROM detalle_compras WHERE id_compra = ? GROUP BY id_producto");
    $stmt->execute([$id]);
    $lineas = $stmt->fetchAll();

    // Verificar que se pueda restar el stock sin quedar en negativo
    $sel = $pdo->prepare("SELECT nombre, stock FROM productos WHERE id_producto = ? FOR UPDATE");
    foreach ($lineas as $l) {
        $sel->execute([$l['id_producto']]);
        $p = $sel->fetch();
        if ($p && $p['stock'] < $l['cantidad']) {
            throw new RuntimeException(
                "No se puede eliminar: parte de \"{$p['nombre']}\" ya se vendió (stock actual {$p['stock']}, la compra aportó {$l['cantidad']})."
            );
        }
    }

    // Restar el stock que había sumado la compra
    $upd = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");
    foreach ($lineas as $l) {
        $upd->execute([$l['cantidad'], $l['id_producto']]);
    }

    $pdo->prepare("DELETE FROM detalle_compras WHERE id_compra = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM compras WHERE id_compra = ?")->execute([$id]);

    $pdo->commit();
    header("Location: index.php?msg=" . urlencode("Compra eliminada y stock ajustado."));
} catch (RuntimeException $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    header("Location: index.php?error=" . urlencode($ex->getMessage()));
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    header("Location: index.php?error=" . urlencode("No se pudo eliminar la compra."));
}
exit;