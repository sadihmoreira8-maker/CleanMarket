<?php
require "../config/db.php";
require "../includes/funciones.php";

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id_producto = ?");
$stmt->execute([$id]);
$prod = $stmt->fetch();

if (!$prod) {
    header("Location: index.php?error=" . urlencode("El producto no existe."));
    exit;
}

$categorias = $pdo->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre")->fetchAll();

$errores = [];
$d = [
    'codigo'        => $prod['codigo'],
    'nombre'        => $prod['nombre'],
    'descripcion'   => $prod['descripcion'] ?? '',
    'id_categoria'  => $prod['id_categoria'],
    'precio_compra' => $prod['precio_compra'],
    'precio_venta'  => $prod['precio_venta'],
    'stock'         => $prod['stock'],
    'stock_minimo'  => $prod['stock_minimo'],
    'estado'        => $prod['estado'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'codigo'        => strtoupper(trim($_POST['codigo'] ?? '')),
        'nombre'        => trim($_POST['nombre'] ?? ''),
        'descripcion'   => trim($_POST['descripcion'] ?? ''),
        'id_categoria'  => (int)($_POST['id_categoria'] ?? 0),
        'precio_compra' => trim($_POST['precio_compra'] ?? ''),
        'precio_venta'  => trim($_POST['precio_venta'] ?? ''),
        'stock'         => trim($_POST['stock'] ?? ''),
        'stock_minimo'  => trim($_POST['stock_minimo'] ?? ''),
        'estado'        => isset($_POST['estado']) ? 1 : 0,
    ];
    $errores = validar_producto($d);

    if (!$errores) {
        try {
            $sql = "UPDATE productos SET codigo=?, nombre=?, descripcion=?, id_categoria=?,
                    precio_compra=?, precio_venta=?, stock=?, stock_minimo=?, estado=?
                    WHERE id_producto=?";
            $pdo->prepare($sql)->execute([
                $d['codigo'], $d['nombre'], $d['descripcion'] ?: null, $d['id_categoria'],
                $d['precio_compra'], $d['precio_venta'], $d['stock'], $d['stock_minimo'], $d['estado'],
                $id,
            ]);
            header("Location: index.php?msg=" . urlencode("Producto actualizado correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Ya existe otro producto con ese código.";
            } else {
                $errores[] = "Error al actualizar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Editar producto</h2>
<?php
$textoBoton = "Actualizar";
require "_form.php";
require "../includes/footer.php";
?>