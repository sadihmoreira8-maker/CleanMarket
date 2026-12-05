<?php
require "../config/db.php";
require "../includes/funciones.php";
require "../includes/header.php";

$porPagina = 20;
$pagina    = max(1, (int)($_GET['p'] ?? 1));
$buscar    = trim($_GET['q'] ?? '');

$from = "FROM ventas v
         JOIN clientes c ON c.id_cliente = v.id_cliente
         JOIN empleados e ON e.id_empleado = v.id_empleado";
$where  = "";
$params = [];

if ($buscar !== '') {
    $where  = " WHERE v.id_venta = ? OR c.cedula LIKE ? OR c.nombres LIKE ? OR c.apellidos LIKE ?";
    $like   = "%$buscar%";
    $params = [(int)$buscar, $like, $like, $like];
}

$stmt = $pdo->prepare("SELECT COUNT(*) $from $where");
$stmt->execute($params);
$totalFilas   = (int)$stmt->fetchColumn();
$totalPaginas = max(1, (int)ceil($totalFilas / $porPagina));
$pagina       = min($pagina, $totalPaginas);
$offset       = ($pagina - 1) * $porPagina;

$sql = "SELECT v.*, c.nombres AS c_nombres, c.apellidos AS c_apellidos,
               e.nombres AS e_nombres, e.apellidos AS e_apellidos,
               (SELECT COUNT(*) FROM detalle_ventas d WHERE d.id_venta = v.id_venta) AS lineas
        $from $where
        ORDER BY v.id_venta DESC
        LIMIT ? OFFSET ?";
$stmt = $pdo->prepare($sql);
$i = 1;
foreach ($params as $p) {
    $stmt->bindValue($i++, $p);
}
$stmt->bindValue($i++, $porPagina, PDO::PARAM_INT);
$stmt->bindValue($i,   $offset,    PDO::PARAM_INT);
$stmt->execute();
$ventas = $stmt->fetchAll();

function url_pagina($p, $q) {
    return "index.php?p=$p" . ($q !== '' ? "&q=" . urlencode($q) : "");
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Ventas</h2>
    <a href="crear.php" class="btn btn-success">+ Nueva venta</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= e($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= e($_GET['error']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form method="get" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="q" class="form-control"
               placeholder="Buscar por N.º de venta, cédula o nombre del cliente"
               value="<?= e($buscar) ?>">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">Buscar</button>
        <?php if ($buscar !== ''): ?>
            <a href="index.php" class="btn btn-outline-secondary">Limpiar</a>
        <?php endif; ?>
    </div>
</form>

<div class="table-responsive">
<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>N.º</th><th>Fecha</th><th>Cliente</th><th>Empleado</th>
            <th>Pago</th><th>Líneas</th><th>Total</th>
            <th style="width:230px">Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ventas as $v): ?>
        <tr>
            <td><?= $v['id_venta'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
            <td><?= e($v['c_nombres'] . ' ' . $v['c_apellidos']) ?></td>
            <td><?= e($v['e_nombres'] . ' ' . $v['e_apellidos']) ?></td>
            <td><?= e($v['metodo_pago']) ?></td>
            <td><?= $v['lineas'] ?></td>
            <td>$<?= number_format($v['total'], 2) ?></td>
            <td>
                <a href="ver.php?id=<?= $v['id_venta'] ?>" class="btn btn-sm btn-info">Ver</a>
                <a href="editar.php?id=<?= $v['id_venta'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <form action="eliminar.php" method="post" class="d-inline"
                      onsubmit="return confirm('¿Eliminar esta venta? Se devolverá el stock de sus productos.');">
                    <input type="hidden" name="id" value="<?= $v['id_venta'] ?>">
                    <button class="btn btn-sm btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$ventas): ?>
        <tr><td colspan="8" class="text-center text-muted">No se encontraron ventas.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

<div class="d-flex justify-content-between align-items-center">
    <span class="text-muted">Total de ventas: <?= $totalFilas ?> (página <?= $pagina ?> de <?= $totalPaginas ?>)</span>
    <nav>
        <ul class="pagination mb-0">
            <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= url_pagina($pagina - 1, $buscar) ?>">Anterior</a>
            </li>
            <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= url_pagina($pagina + 1, $buscar) ?>">Siguiente</a>
            </li>
        </ul>
    </nav>
</div>
<?php require "../includes/footer.php"; ?>