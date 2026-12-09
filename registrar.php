<?php
declare(strict_types=1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$producto     = trim((string)($_POST['Producto'] ?? ''));
$descripcion  = trim((string)($_POST['Descripcion'] ?? ''));
$precioCompra = filter_var($_POST['PrecioCompra'] ?? '', FILTER_VALIDATE_FLOAT);
$precioVenta  = filter_var($_POST['PrecioVenta'] ?? '', FILTER_VALIDATE_FLOAT);
$existencia   = filter_var($_POST['Existencia'] ?? '', FILTER_VALIDATE_INT);

if (
    $producto === '' || mb_strlen($producto) > 100 ||
    $descripcion === '' || mb_strlen($descripcion) > 255 ||
    $precioCompra === false || $precioCompra <= 0 ||
    $precioVenta === false ||
    $existencia === false || $existencia < 0
) {
    header('Location: index.php?msg=error');
    exit;
}

if (round($precioVenta, 2) < round($precioCompra, 2)) {
    header('Location: index.php?msg=precio');
    exit;
}

try {
    require_once __DIR__ . '/model/conexion.php';
    $stmt = $conexion->prepare(
        'INSERT INTO productos (Producto, Descripcion, PrecioCompra, PrecioVenta, Existencia) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssddi', $producto, $descripcion, $precioCompra, $precioVenta, $existencia);
    $stmt->execute();
    $ok = $stmt->affected_rows === 1;
    $stmt->close();
    $conexion->close();

    header('Location: index.php?msg=' . ($ok ? 'ok' : 'error'));
    exit;
} catch (Throwable $e) {
    error_log($e->getMessage());
    header('Location: index.php?msg=error');
    exit;
}