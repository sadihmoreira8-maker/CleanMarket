<?php
require "../config/db.php";
require "../includes/funciones.php";

$categorias = $pdo->query("SELECT id_categoria, nombre FROM categorias ORDER BY nombre")->fetchAll();

$errores = [];
$d = [
    'codigo' => '', 'nombre' => '', 'descripcion' => '', 'id_categoria' => 0,
    'precio_compra' => '', 'precio_venta' => '', 'stock' => 0, 'stock_minimo' => 5, 'estado' => 1,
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
            $sql = "INSERT INTO productos
                    (codigo, nombre, descripcion, id_categoria, precio_compra, precio_venta, stock, stock_minimo, estado)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $pdo->prepare($sql)->execute([
                $d['codigo'], $d['nombre'], $d['descripcion'] ?: null, $d['id_categoria'],
                $d['precio_compra'], $d['precio_venta'], $d['stock'], $d['stock_minimo'], $d['estado'],
            ]);
            header("Location: index.php?msg=" . urlencode("Producto creado correctamente."));
            exit;
        } catch (PDOException $ex) {
            if ($ex->getCode() == 23000) {
                $errores[] = "Ya existe un producto con ese código o la categoría no es válida.";
            } else {
                $errores[] = "Error al guardar: " . $ex->getMessage();
            }
        }
    }
}

require "../includes/header.php";
?>
<h2>Nuevo producto</h2>
<?php
$textoBoton = "Guardar";
require "_form.php";
require "../includes/footer.php";
?>