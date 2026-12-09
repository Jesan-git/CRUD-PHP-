<!-- esto te toca a ti hdp -->
 <!-- se llamaba eleminar jaja -->
<?php
include_once "model/conexion.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

$producto = null;
if ($id !== null && $id !== false) {
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE IdProducto = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $producto = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

include 'template/header.php';
?>

<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <?php if (!$producto) { ?>
        <div class="alert alert-danger">El producto no existe o el identificador no es válido.</div>
        <a href="index.php" class="btn btn-secondary">Volver al listado</a>

      <?php } else { ?>
        <div class="card">
          <div class="card-header">Eliminar producto</div>
          <div class="card-body">
            <table class="table table-sm">
              <tr><th>Identificador</th><td><?php echo htmlspecialchars($producto['IdProducto']); ?></td></tr>
              <tr><th>Producto</th><td><?php echo htmlspecialchars($producto['Producto']); ?></td></tr>
              <tr><th>Descripción</th><td><?php echo htmlspecialchars($producto['Descripcion']); ?></td></tr>
              <tr><th>Precio de compra</th><td>$<?php echo htmlspecialchars($producto['PrecioCompra']); ?></td></tr>
              <tr><th>Precio de venta</th><td>$<?php echo htmlspecialchars($producto['PrecioVenta']); ?></td></tr>
              <tr><th>Existencia</th><td><?php echo htmlspecialchars($producto['Existencia']); ?> unidades</td></tr>
            </table>

            <div class="alert alert-warning">
              <strong>ADVERTENCIA:</strong> ¿Está seguro de que desea eliminar este producto
              del inventario? Esta acción es permanente y no se podrá deshacer.
            </div>

            <form method="POST" action="confirmar_eliminacion.php" class="d-flex gap-2">
              <input type="hidden" name="id" value="<?php echo (int)$producto['IdProducto']; ?>">
              <button type="submit" class="btn btn-danger">Confirmar eliminación</button>
              <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
          </div>
        </div>
      <?php } ?>

    </div>
  </div>
</div>

<?php include 'template/footer.php'; ?>