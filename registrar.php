<?php


mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

$errores = [];
$mensajeExito = 'listo papu';
$mensajeError = '';

$datos = [
    'producto'     => '',
    'descripcion'  => '',
    'precioCompra' => '',
    'precioVenta'  => '',
    'existencia'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---------- Recepción de datos (POST) ----------
    foreach ($datos as $campo => $_) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }

    // ---------- Validación en PHP ----------
    if ($datos['producto'] === '') {
        $errores[] = 'El nombre del producto es obligatorio.';
    } elseif (mb_strlen($datos['producto']) > 100) {
        $errores[] = 'El producto no puede exceder 100 caracteres.';
    }

    if ($datos['descripcion'] === '') {
        $errores[] = 'La descripción es obligatoria.';
    } elseif (mb_strlen($datos['descripcion']) > 255) {
        $errores[] = 'La descripción no puede exceder 255 caracteres.';
    }

    // DECIMAL(10,2): hasta 8 enteros y 2 decimales, sin signo negativo
    $patronDecimal = '/^\d{1,8}(\.\d{1,2})?$/';

    $compraValida = preg_match($patronDecimal, $datos['precioCompra']) === 1;
    if (!$compraValida) {
        $errores[] = 'El precio de compra debe ser un número positivo válido (máximo 2 decimales).';
    } elseif ((float)$datos['precioCompra'] <= 0) {
        $errores[] = 'El precio de compra debe ser mayor que cero.';
        $compraValida = false;
    }

    $ventaValida = preg_match($patronDecimal, $datos['precioVenta']) === 1;
    if (!$ventaValida) {
        $errores[] = 'El precio de venta debe ser un número positivo válido (máximo 2 decimales).';
    } elseif ($compraValida
        && round((float)$datos['precioVenta'], 2) < round((float)$datos['precioCompra'], 2)) {
        $errores[] = 'El precio de venta debe ser mayor o igual al precio de compra.';
    }

    $existencia = filter_var($datos['existencia'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0],
    ]);
    if ($existencia === false) {
        $errores[] = 'La existencia debe ser un número entero mayor o igual a cero.';
    }

    // ---------- INSERT con consulta preparada ----------
    if (empty($errores)) {
        try {
            require_once __DIR__ . '/model/conexion.php';

            $sql = 'INSERT INTO productos
                        (Producto, Descripcion, PrecioCompra, PrecioVenta, Existencia)
                    VALUES (?, ?, ?, ?, ?)';
            $stmt = $conexion->prepare($sql);

            $precioCompra = (float)$datos['precioCompra'];
            $precioVenta  = (float)$datos['precioVenta'];

            $stmt->bind_param(
                'ssddi',
                $datos['producto'],
                $datos['descripcion'],
                $precioCompra,
                $precioVenta,
                $existencia
            );
            $stmt->execute();

            if ($stmt->affected_rows === 1) {
                $mensajeExito = 'Producto registrado correctamente (ID: ' . $conexion->insert_id . ').';
                foreach ($datos as $campo => $_) {
                    $datos[$campo] = '';
                }
            } else {
                $mensajeError = 'No se pudo registrar el producto.';
            }

            $stmt->close();
            $conexion->close();
        } catch (mysqli_sql_exception $e) {
            error_log('Error al registrar producto: ' . $e->getMessage());
            $mensajeError = 'No se pudo registrar el producto. Intente de nuevo más tarde.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrar producto | Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column h-100">

<!-- Navbar fija (plantilla Sticky Footer Navbar) -->
<header>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Inventario</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#menuPrincipal" aria-controls="menuPrincipal"
                    aria-expanded="false" aria-label="Mostrar menú">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="registrar.php">Registrar producto</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php">Consultar inventario</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- Contenido principal -->
<main class="flex-shrink-0">
    <div class="container" style="margin-top: 70px;">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">

                <h1 class="h3 mt-4 mb-3">Registrar producto</h1>

                <?php if ($mensajeExito): ?>
                    <div class="alert alert-success" role="alert">
                        <?= e($mensajeExito) ?>
                        <a href="index.php" class="alert-link">Ir al inventario</a>
                    </div>
                <?php endif; ?>

                <?php if ($mensajeError): ?>
                    <div class="alert alert-danger" role="alert"><?= e($mensajeError) ?></div>
                <?php endif; ?>

                <?php if ($errores): ?>
                    <div class="alert alert-warning" role="alert">
                        <strong>Corrija lo siguiente:</strong>
                        <ul class="mb-0">
                            <?php foreach ($errores as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="registrar.php" class="card card-body shadow-sm">

                    <div class="mb-3">
                        <label for="producto" class="form-label">Producto</label>
                        <input type="text" class="form-control" id="producto" name="producto"
                               maxlength="100" required value="<?= e($datos['producto']) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion"
                                  rows="3" maxlength="255" required><?= e($datos['descripcion']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="precioCompra" class="form-label">Precio de compra</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="precioCompra" name="precioCompra"
                                       step="0.01" min="0.01" max="99999999.99" required
                                       value="<?= e($datos['precioCompra']) ?>">
                            </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="precioVenta" class="form-label">Precio de venta</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="precioVenta" name="precioVenta"
                                       step="0.01" min="0.01" max="99999999.99" required
                                       value="<?= e($datos['precioVenta']) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="existencia" class="form-label">Existencia</label>
                        <input type="number" class="form-control" id="existencia" name="existencia"
                               step="1" min="0" required value="<?= e($datos['existencia']) ?>">
                    </div>

                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Registrar producto</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</main>

<!-- Footer fijo al fondo (Sticky Footer) -->
<footer class="footer mt-auto py-3 bg-body-tertiary">
    <div class="container">
        <span class="text-body-secondary">UAS | Facultad de Informática Mazatlán | Fundamentos de Desarrollo Web</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>