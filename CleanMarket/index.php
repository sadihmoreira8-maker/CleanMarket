<?php
require "config/db.php";
require "includes/funciones.php";
require "includes/header.php";

// Conteos generales
$conteos = [
    'productos'   => $pdo->query("SELECT COUNT(*) FROM productos WHERE estado = 1")->fetchColumn(),
    'categorias'  => $pdo->query("SELECT COUNT(*) FROM categorias")->fetchColumn(),
    'clientes'    => $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn(),
    'proveedores' => $pdo->query("SELECT COUNT(*) FROM proveedores")->fetchColumn(),
    'empleados'   => $pdo->query("SELECT COUNT(*) FROM empleados")->fetchColumn(),
];

// Indicadores de ventas y compras
$totalVentas   = (int)$pdo->query("SELECT COUNT(*) FROM ventas")->fetchColumn();
$montoVentas   = (float)$pdo->query("SELECT COALESCE(SUM(total), 0) FROM ventas")->fetchColumn();
$ventasHoy     = $pdo->query("SELECT COUNT(*) AS n, COALESCE(SUM(total), 0) AS monto FROM ventas WHERE DATE(fecha) = CURDATE()")->fetch();
$totalCompras  = (int)$pdo->query("SELECT COUNT(*) FROM compras")->fetchColumn();

// Productos con stock bajo (activos)
$stockBajo = $pdo->query(
    "SELECT codigo, nombre, stock, stock_minimo
     FROM productos
     WHERE estado = 1 AND stock <= stock_minimo
     ORDER BY stock ASC, nombre
     LIMIT 8"
)->fetchAll();
$totalStockBajo = (int)$pdo->query("SELECT COUNT(*) FROM productos WHERE estado = 1 AND stock <= stock_minimo")->fetchColumn();

// Últimas 5 ventas
$ultimas = $pdo->query(
    "SELECT v.id_venta, v.fecha, v.total, v.metodo_pago, c.nombres, c.apellidos
     FROM ventas v
     JOIN clientes c ON c.id_cliente = v.id_cliente
     ORDER BY v.id_venta DESC
     LIMIT 5"
)->fetchAll();

// Los 5 productos más vendidos
$masVendidos = $pdo->query(
    "SELECT p.nombre, SUM(d.cantidad) AS unidades
     FROM detalle_ventas d
     JOIN productos p ON p.id_producto = d.id_producto
     GROUP BY p.id_producto, p.nombre
     ORDER BY unidades DESC
     LIMIT 5"
)->fetchAll();
?>

<div class="mb-4">
    <h1 class="h3 mb-1">Panel principal</h1>
    <p class="text-muted mb-0">CleanMarket · Sistema de gestión de compra y venta de artículos de limpieza y aseo personal</p>
</div>

<!-- Indicadores -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-primary h-100">
            <div class="card-body">
                <div class="text-muted small">Ventas registradas</div>
                <div class="fs-3 fw-bold"><?= number_format($totalVentas) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-success h-100">
            <div class="card-body">
                <div class="text-muted small">Monto total vendido</div>
                <div class="fs-3 fw-bold">$<?= number_format($montoVentas, 2) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-info h-100">
            <div class="card-body">
                <div class="text-muted small">Ventas de hoy</div>
                <div class="fs-3 fw-bold"><?= (int)$ventasHoy['n'] ?></div>
                <div class="small text-muted">$<?= number_format($ventasHoy['monto'], 2) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card <?= $totalStockBajo > 0 ? 'border-danger' : 'border-secondary' ?> h-100">
            <div class="card-body">
                <div class="text-muted small">Productos con stock bajo</div>
                <div class="fs-3 fw-bold <?= $totalStockBajo > 0 ? 'text-danger' : '' ?>"><?= $totalStockBajo ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Accesos a módulos -->
<h2 class="h5 mb-3">Módulos</h2>
<div class="row g-3 mb-4">
    <?php
    $modulos = [
        ['ventas/',      'Ventas',      number_format($totalVentas) . ' registradas',  'primary'],
        ['compras/',     'Compras',     $totalCompras . ' registradas',                'primary'],
        ['productos/',   'Productos',   $conteos['productos'] . ' activos',            'success'],
        ['categorias/',  'Categorías',  $conteos['categorias'] . ' registradas',       'success'],
        ['clientes/',    'Clientes',    $conteos['clientes'] . ' registrados',         'secondary'],
        ['proveedores/', 'Proveedores', $conteos['proveedores'] . ' registrados',      'secondary'],
        ['empleados/',   'Empleados',   $conteos['empleados'] . ' registrados',        'secondary'],
    ];
    foreach ($modulos as [$ruta, $titulo, $detalle, $color]): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <a href="<?= $base . $ruta ?>" class="text-decoration-none">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h3 class="h6 text-<?= $color ?> mb-1"><?= $titulo ?></h3>
                        <div class="small text-muted"><?= $detalle ?></div>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Accesos rápidos -->
<div class="mb-4">
    <a href="<?= $base ?>ventas/crear.php" class="btn btn-primary">+ Nueva venta</a>
    <a href="<?= $base ?>compras/crear.php" class="btn btn-outline-primary">+ Nueva compra</a>
    <a href="<?= $base ?>productos/crear.php" class="btn btn-outline-success">+ Nuevo producto</a>
    <a href="<?= $base ?>clientes/crear.php" class="btn btn-outline-secondary">+ Nuevo cliente</a>
</div>

<div class="row g-4">
    <!-- Últimas ventas -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Últimas ventas</strong>
                <a href="<?= $base ?>ventas/" class="small">Ver todas</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead>
                        <tr><th>N.º</th><th>Fecha</th><th>Cliente</th><th>Pago</th><th class="text-end">Total</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($ultimas as $v): ?>
                        <tr>
                            <td><a href="<?= $base ?>ventas/ver.php?id=<?= $v['id_venta'] ?>"><?= $v['id_venta'] ?></a></td>
                            <td><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
                            <td><?= e($v['nombres'] . ' ' . $v['apellidos']) ?></td>
                            <td><?= e($v['metodo_pago']) ?></td>
                            <td class="text-end">$<?= number_format($v['total'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$ultimas): ?>
                        <tr><td colspan="5" class="text-center text-muted">Aún no hay ventas.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <!-- Stock bajo -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Stock bajo</strong>
                <a href="<?= $base ?>productos/" class="small">Ver productos</a>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($stockBajo as $p): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= e($p['codigo']) ?> · <?= e($p['nombre']) ?></span>
                        <span class="badge bg-danger"><?= $p['stock'] ?> / mín. <?= $p['stock_minimo'] ?></span>
                    </li>
                <?php endforeach; ?>
                <?php if (!$stockBajo): ?>
                    <li class="list-group-item text-muted">Todos los productos tienen stock suficiente.</li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Más vendidos -->
        <div class="card">
            <div class="card-header"><strong>Productos más vendidos</strong></div>
            <ul class="list-group list-group-flush">
                <?php foreach ($masVendidos as $m): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><?= e($m['nombre']) ?></span>
                        <span class="badge bg-primary"><?= number_format($m['unidades']) ?> uds.</span>
                    </li>
                <?php endforeach; ?>
                <?php if (!$masVendidos): ?>
                    <li class="list-group-item text-muted">Aún no hay datos de ventas.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<?php require "includes/footer.php"; ?>