<?php
include_once "model/conexion.php";

/* Función auxiliar: busca un producto por id con consulta preparada */
function buscarProducto(mysqli $conexion, int $id): ?array
{
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE IdProducto = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $fila ?: null;
}

/* ---------- POST: guardar cambios ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'IdProducto', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);
    $precioVenta = filter_var($_POST['PrecioVenta'] ?? '', FILTER_VALIDATE_FLOAT);
    $existencia  = filter_var($_POST['Existencia'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0]
    ]);

    if ($id === null || $id === false || $precioVenta === false || $existencia === false) {
        header("Location: index.php?msg=error");
        exit;
    }

    /* Comprobar que existe y leer el precio de compra DE LA BASE */
    $actual = buscarProducto($conexion, $id);
    if ($actual === null) {
        $conexion->close();
        header("Location: index.php?msg=error");
        exit;
    }

    if (round($precioVenta, 2) < round((float)$actual['PrecioCompra'], 2)) {
        $conexion->close();
        header("Location: index.php?msg=error");
        exit;
    }

    $stmt = $conexion->prepare(
        "UPDATE productos SET PrecioVenta = ?, Existencia = ? WHERE IdProducto = ?"
    );
    $stmt->bind_param("dii", $precioVenta, $existencia, $id);
    $ok = $stmt->execute();   // no usamos affected_rows: vale 0 si no hubo cambios
    $stmt->close();
    $conexion->close();

    header("Location: index.php?msg=" . ($ok ? "ok" : "error"));
    exit;
}

/* ---------- GET: mostrar formulario ---------- */
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

$p = ($id !== null && $id !== false) ? buscarProducto($conexion, $id) : null;

include 'template/header.php';
?>

<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <?php if ($p === null) { ?>
        <div class="alert alert-danger">El producto no existe o el identificador no es válido.</div>
        <a href="index.php" class="btn btn-secondary">Volver al listado</a>

      <?php } else { ?>
      <div class="card">
        <div class="card-header">Actualizar producto</div>
        <div class="card-body">

          <!-- Datos no editables -->
          <table class="table table-sm">
            <tr><th>Identificador</th><td><?php echo (int)$p['IdProducto']; ?></td></tr>
            <tr><th>Producto</th><td><?php echo htmlspecialchars($p['Producto']); ?></td></tr>
            <tr><th>Descripción</th><td><?php echo htmlspecialchars($p['Descripcion']); ?></td></tr>
            <tr><th>Precio de compra</th><td>$<?php echo htmlspecialchars($p['PrecioCompra']); ?></td></tr>
          </table>

          <!-- Datos editables -->
          <form method="POST" action="actualizar.php">
            <input type="hidden" name="IdProducto" value="<?php echo (int)$p['IdProducto']; ?>">

            <div class="mb-3">
              <label class="form-label">Precio de venta</label>
              <input type="number" class="form-control" name="PrecioVenta"
                     min="<?php echo htmlspecialchars($p['PrecioCompra']); ?>"
                     max="99999999.99" step="0.01" required
                     value="<?php echo htmlspecialchars($p['PrecioVenta']); ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Existencia</label>
              <input type="number" class="form-control" name="Existencia"
                     min="0" step="1" required
                     value="<?php echo htmlspecialchars($p['Existencia']); ?>">
            </div>

            <div class="d-flex justify-content-end gap-2">
              <a href="index.php" class="btn btn-secondary">Cancelar</a>
              <button type="submit" class="btn btn-warning">Guardar cambios</button>
            </div>
          </form>

        </div>
      </div>
      <?php } ?>

    </div>
  </div>
</div>

<?php include 'template/footer.php'; ?>