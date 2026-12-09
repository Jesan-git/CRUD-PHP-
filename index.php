<?php include 'template/header.php'; ?>

<?php
include_once "model/conexion.php";

/* Búsqueda: GET + consulta preparada con LIKE */
$buscar = trim($_GET['buscar'] ?? '');

if ($buscar !== '') {
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE Producto LIKE ?");
    $patron = "%" . $buscar . "%";
    $stmt->bind_param("s", $patron);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = $conexion->query("SELECT * FROM productos");
}

/* Indicadores: independientes de la búsqueda, 0 si no hay registros */
$ind = $conexion->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(Existencia), 0) AS unidades,
            COALESCE(SUM(PrecioCompra * Existencia), 0) AS valor_compra,
            COALESCE(SUM(PrecioVenta * Existencia), 0) AS valor_venta
     FROM productos"
)->fetch_assoc();

$msg = $_GET['msg'] ?? '';
?>

<div class="container mt-4">

  <?php if ($msg === 'ok') { ?>
    <div class="alert alert-success">Operación realizada correctamente.</div>
  <?php } elseif ($msg === 'error') { ?>
    <div class="alert alert-danger">Ocurrió un error. Revisa los datos.</div>
  <?php } ?>

  <!-- Indicadores -->
  <div class="row text-center mb-4">
    <div class="col-md-3"><div class="card p-2">
      <small>Registros</small><strong><?php echo $ind['total']; ?></strong></div></div>
    <div class="col-md-3"><div class="card p-2">
      <small>Unidades</small><strong><?php echo $ind['unidades']; ?></strong></div></div>
    <div class="col-md-3"><div class="card p-2">
      <small>Valor de compra</small><strong>$<?php echo number_format($ind['valor_compra'], 2); ?></strong></div></div>
    <div class="col-md-3"><div class="card p-2">
      <small>Valor de venta potencial</small><strong>$<?php echo number_format($ind['valor_venta'], 2); ?></strong></div></div>
  </div>

  <div class="row">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">Lista de productos</div>
        <div class="p-3">

          <form method="GET" action="index.php" class="d-flex gap-2 mb-3">
            <input type="text" name="buscar" class="form-control"
                   placeholder="Buscar producto"
                   value="<?php echo htmlspecialchars($buscar); ?>">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="index.php" class="btn btn-secondary">Mostrar todos</a>
          </form>

          <?php if ($resultado->num_rows === 0) { ?>
            <div class="alert alert-warning">No se encontraron productos.</div>
          <?php } else { ?>
          <table class="table align-middle">
            <thead>
              <tr>
                <th>ID</th><th>Producto</th><th>Descripción</th>
                <th>P. compra</th><th>P. venta</th><th>Existencia</th><th>Acciones</th>
              </tr>
            </thead>
            <tbody>
            <?php while ($p = $resultado->fetch_assoc()) {
                $clase = '';
                if ($p['Existencia'] == 0) { $clase = 'table-danger'; }
                elseif ($p['Existencia'] <= 5) { $clase = 'table-warning'; }
            ?>
              <tr class="<?php echo $clase; ?>">
                <td><?php echo htmlspecialchars($p['IdProducto']); ?></td>
                <td><?php echo htmlspecialchars($p['Producto']); ?></td>
                <td><?php echo htmlspecialchars($p['Descripcion']); ?></td>
                <td>$<?php echo htmlspecialchars($p['PrecioCompra']); ?></td>
                <td>$<?php echo htmlspecialchars($p['PrecioVenta']); ?></td>
                <td>
                  <?php echo htmlspecialchars($p['Existencia']); ?>
                  <?php if ($p['Existencia'] == 0) { echo '— Agotado'; } ?>
                </td>
                <td>
                  <a class="btn btn-sm btn-warning"
                     href="actualizar.php?id=<?php echo (int)$p['IdProducto']; ?>">Actualizar</a>
                  <a class="btn btn-sm btn-danger"
                     href="eliminar.php?id=<?php echo (int)$p['IdProducto']; ?>">Eliminar</a>
                </td>
              </tr>
            <?php } ?>
            </tbody>
          </table>
          <?php } ?>

        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card">
        <div class="card-header">Agregar producto</div>
        <form class="p-3" method="POST" action="registrar.php">
          <div class="mb-3">
            <label class="form-label">Producto</label>
            <input type="text" class="form-control" name="txtproducto" maxlength="100" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <input type="text" class="form-control" name="txtdescripcion" maxlength="255" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Precio de compra</label>
            <input type="number" class="form-control" name="txtcompra" min="0.01" step="0.01" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Precio de venta</label>
            <input type="number" class="form-control" name="txtventa" min="0.01" step="0.01" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Existencia</label>
            <input type="number" class="form-control" name="txtexistencia" min="0" step="1" required>
          </div>
          <div class="d-grid">
            <input type="submit" class="btn btn-primary" value="Registrar producto">
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'template/footer.php'; ?>