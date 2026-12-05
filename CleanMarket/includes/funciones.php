<?php
// Escapa texto para mostrarlo en HTML de forma segura
function e($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

// Validación de categorías (se usa al crear y al editar)
function validar_categoria($nombre, $descripcion) {
    $errores = [];
    if ($nombre === '') {
        $errores[] = "El nombre es obligatorio.";
    } elseif (mb_strlen($nombre) > 100) {
        $errores[] = "El nombre no puede pasar de 100 caracteres.";
    }
    if (mb_strlen($descripcion) > 255) {
        $errores[] = "La descripción no puede pasar de 255 caracteres.";
    }
    return $errores;
}

// Validación de productos (se usa al crear y al editar)
function validar_producto($d) {
    $errores = [];

    if ($d['codigo'] === '') {
        $errores[] = "El código es obligatorio.";
    } elseif (mb_strlen($d['codigo']) > 30) {
        $errores[] = "El código no puede pasar de 30 caracteres.";
    }

    if ($d['nombre'] === '') {
        $errores[] = "El nombre es obligatorio.";
    } elseif (mb_strlen($d['nombre']) > 150) {
        $errores[] = "El nombre no puede pasar de 150 caracteres.";
    }

    if (mb_strlen($d['descripcion']) > 255) {
        $errores[] = "La descripción no puede pasar de 255 caracteres.";
    }

    if ($d['id_categoria'] <= 0) {
        $errores[] = "Debes seleccionar una categoría.";
    }

    if (!is_numeric($d['precio_compra']) || $d['precio_compra'] < 0) {
        $errores[] = "El precio de compra debe ser un número mayor o igual a 0.";
    }

    if (!is_numeric($d['precio_venta']) || $d['precio_venta'] <= 0) {
        $errores[] = "El precio de venta debe ser un número mayor que 0.";
    }

    if (is_numeric($d['precio_compra']) && is_numeric($d['precio_venta'])
        && $d['precio_venta'] < $d['precio_compra']) {
        $errores[] = "El precio de venta no puede ser menor que el de compra.";
    }

    if (filter_var($d['stock'], FILTER_VALIDATE_INT) === false || $d['stock'] < 0) {
        $errores[] = "El stock debe ser un número entero mayor o igual a 0.";
    }

    if (filter_var($d['stock_minimo'], FILTER_VALIDATE_INT) === false || $d['stock_minimo'] < 0) {
        $errores[] = "El stock mínimo debe ser un número entero mayor o igual a 0.";
    }

    return $errores;
}

// Validación de clientes (se usa al crear y al editar)
function validar_cliente($d) {
    $errores = [];

    if (!preg_match('/^[0-9]{10}$/', $d['cedula'])) {
        $errores[] = "La cédula debe tener exactamente 10 dígitos numéricos.";
    }

    $patronNombre = '/^[\p{L}\s\.\'-]+$/u';

    if ($d['nombres'] === '') {
        $errores[] = "Los nombres son obligatorios.";
    } elseif (mb_strlen($d['nombres']) > 100) {
        $errores[] = "Los nombres no pueden pasar de 100 caracteres.";
    } elseif (!preg_match($patronNombre, $d['nombres'])) {
        $errores[] = "Los nombres solo pueden contener letras.";
    }

    if ($d['apellidos'] === '') {
        $errores[] = "Los apellidos son obligatorios.";
    } elseif (mb_strlen($d['apellidos']) > 100) {
        $errores[] = "Los apellidos no pueden pasar de 100 caracteres.";
    } elseif (!preg_match($patronNombre, $d['apellidos'])) {
        $errores[] = "Los apellidos solo pueden contener letras.";
    }

    if ($d['telefono'] !== '' && !preg_match('/^[0-9]{7,15}$/', $d['telefono'])) {
        $errores[] = "El teléfono debe tener entre 7 y 15 dígitos, solo números.";
    }

    if (mb_strlen($d['direccion']) > 200) {
        $errores[] = "La dirección no puede pasar de 200 caracteres.";
    }

    if ($d['correo'] !== '') {
        if (mb_strlen($d['correo']) > 100) {
            $errores[] = "El correo no puede pasar de 100 caracteres.";
        } elseif (!filter_var($d['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El correo no tiene un formato válido.";
        }
    }

    return $errores;
}

// Validación de proveedores (se usa al crear y al editar)
function validar_proveedor($d) {
    $errores = [];

    if (!preg_match('/^[0-9]{13}$/', $d['ruc'])) {
        $errores[] = "El RUC debe tener exactamente 13 dígitos numéricos.";
    }

    if ($d['nombre'] === '') {
        $errores[] = "El nombre del proveedor es obligatorio.";
    } elseif (mb_strlen($d['nombre']) > 150) {
        $errores[] = "El nombre no puede pasar de 150 caracteres.";
    }

    if ($d['telefono'] !== '' && !preg_match('/^[0-9]{7,15}$/', $d['telefono'])) {
        $errores[] = "El teléfono debe tener entre 7 y 15 dígitos, solo números.";
    }

    if (mb_strlen($d['direccion']) > 200) {
        $errores[] = "La dirección no puede pasar de 200 caracteres.";
    }

    if ($d['correo'] !== '') {
        if (mb_strlen($d['correo']) > 100) {
            $errores[] = "El correo no puede pasar de 100 caracteres.";
        } elseif (!filter_var($d['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El correo no tiene un formato válido.";
        }
    }

    return $errores;
}

// Cargos permitidos para empleados
function cargos_empleado() {
    return ['Administrador', 'Cajero', 'Bodeguero'];
}

// Validación de empleados (se usa al crear y al editar)
function validar_empleado($d) {
    $errores = [];

    if (!preg_match('/^[0-9]{10}$/', $d['cedula'])) {
        $errores[] = "La cédula debe tener exactamente 10 dígitos numéricos.";
    }

    $patronNombre = '/^[\p{L}\s\.\'-]+$/u';

    if ($d['nombres'] === '') {
        $errores[] = "Los nombres son obligatorios.";
    } elseif (mb_strlen($d['nombres']) > 100) {
        $errores[] = "Los nombres no pueden pasar de 100 caracteres.";
    } elseif (!preg_match($patronNombre, $d['nombres'])) {
        $errores[] = "Los nombres solo pueden contener letras.";
    }

    if ($d['apellidos'] === '') {
        $errores[] = "Los apellidos son obligatorios.";
    } elseif (mb_strlen($d['apellidos']) > 100) {
        $errores[] = "Los apellidos no pueden pasar de 100 caracteres.";
    } elseif (!preg_match($patronNombre, $d['apellidos'])) {
        $errores[] = "Los apellidos solo pueden contener letras.";
    }

    if (!in_array($d['cargo'], cargos_empleado(), true)) {
        $errores[] = "Debes seleccionar un cargo válido.";
    }

    if ($d['telefono'] !== '' && !preg_match('/^[0-9]{7,15}$/', $d['telefono'])) {
        $errores[] = "El teléfono debe tener entre 7 y 15 dígitos, solo números.";
    }

    return $errores;
}

// Métodos de pago permitidos
function metodos_pago() {
    return ['Efectivo', 'Tarjeta', 'Transferencia'];
}

// Validación de la cabecera de una venta (se usa al crear y al editar)
function validar_cabecera_venta($d) {
    $errores = [];
    if ($d['id_cliente'] <= 0) {
        $errores[] = "Debes seleccionar un cliente.";
    }
    if ($d['id_empleado'] <= 0) {
        $errores[] = "Debes seleccionar un empleado.";
    }
    if (!in_array($d['metodo_pago'], metodos_pago(), true)) {
        $errores[] = "Debes seleccionar un método de pago válido.";
    }
    return $errores;
}

// Validación completa de una venta nueva (cabecera + líneas)
function validar_venta($d, $lineas) {
    $errores = validar_cabecera_venta($d);

    if (!$lineas) {
        $errores[] = "Debes agregar al menos un producto.";
    }

    foreach ($lineas as $i => $l) {
        $n = $i + 1;
        if ($l['id_producto'] <= 0) {
            $errores[] = "Línea $n: selecciona un producto.";
        }
        if (filter_var($l['cantidad'], FILTER_VALIDATE_INT) === false || $l['cantidad'] <= 0) {
            $errores[] = "Línea $n: la cantidad debe ser un número entero mayor que 0.";
        }
    }
    return $errores;
}

// Validación de la cabecera de una compra (se usa al crear y al editar)
function validar_cabecera_compra($d) {
    $errores = [];
    if ($d['id_proveedor'] <= 0) {
        $errores[] = "Debes seleccionar un proveedor.";
    }
    if ($d['id_empleado'] <= 0) {
        $errores[] = "Debes seleccionar un empleado.";
    }
    return $errores;
}

// Validación completa de una compra nueva (cabecera + líneas)
function validar_compra($d, $lineas) {
    $errores = validar_cabecera_compra($d);

    if (!$lineas) {
        $errores[] = "Debes agregar al menos un producto.";
    }

    foreach ($lineas as $i => $l) {
        $n = $i + 1;
        if ($l['id_producto'] <= 0) {
            $errores[] = "Línea $n: selecciona un producto.";
        }
        if (filter_var($l['cantidad'], FILTER_VALIDATE_INT) === false
            || $l['cantidad'] <= 0 || $l['cantidad'] > 100000) {
            $errores[] = "Línea $n: la cantidad debe ser un entero entre 1 y 100000.";
        }
        if (!is_numeric($l['precio']) || $l['precio'] <= 0 || $l['precio'] > 99999999.99) {
            $errores[] = "Línea $n: el precio unitario debe ser un número mayor que 0.";
        }
    }
    return $errores;
}