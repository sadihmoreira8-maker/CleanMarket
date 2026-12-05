<?php
$base = "/CleanMarket/";

// ¿Estamos en el panel principal?
$esInicio = (strcasecmp($_SERVER['SCRIPT_NAME'], $base . 'index.php') === 0);

// Función para marcar como activo el módulo en el que estamos
function nav_activo($carpeta) {
    global $base;
    return (stripos($_SERVER['SCRIPT_NAME'], $base . $carpeta) === 0) ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CleanMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-3">
    <div class="container">
        <a class="navbar-brand" href="<?= $base ?>">CleanMarket</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <div class="navbar-nav ms-auto">
                <a class="nav-link<?= $esInicio ? ' active' : '' ?>" href="<?= $base ?>">Inicio</a>
                <a class="nav-link<?= nav_activo('categorias/') ?>" href="<?= $base ?>categorias/">Categorías</a>
                <a class="nav-link<?= nav_activo('productos/') ?>" href="<?= $base ?>productos/">Productos</a>
                <a class="nav-link<?= nav_activo('clientes/') ?>" href="<?= $base ?>clientes/">Clientes</a>
                <a class="nav-link<?= nav_activo('proveedores/') ?>" href="<?= $base ?>proveedores/">Proveedores</a>
                <a class="nav-link<?= nav_activo('empleados/') ?>" href="<?= $base ?>empleados/">Empleados</a>
                <a class="nav-link<?= nav_activo('ventas/') ?>" href="<?= $base ?>ventas/">Ventas</a>
                <a class="nav-link<?= nav_activo('compras/') ?>" href="<?= $base ?>compras/">Compras</a>
            </div>
        </div>
    </div>
</nav>
<div class="container">
<?php if (!$esInicio): ?>
    <a href="<?= $base ?>" class="btn btn-sm btn-outline-secondary mb-3">&larr; Volver al panel principal</a>
<?php endif; ?>