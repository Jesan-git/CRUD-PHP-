<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>


<?php include 'template/header.php' ?>


<?php
include_once "model/conexion.php";
$resultado = $conexion->query("SELECT * FROM productos");?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="card">
        <div class="card-header">
          Lista de Prodcutos</div>
      </div>
      <div class="p-4">
        <table class="table align-middle">
          <thead>
            <tr>
              <th scope="col">ID</th>
              <th scope="col">PRODUCTO</th>
              <th scope="col">Precio Venta</th>
              <th scope="col">EXISTENCIA</th>
            </tr>
          </thead>
          <tbody>
<?php while ($p = $resultado->fetch_assoc()) { ?>
<tr>
  <td><?php echo htmlspecialchars($p['IdProducto']); ?></td>
  <td><?php echo htmlspecialchars($p['Producto']); ?></td>
  <td>$<?php echo htmlspecialchars($p['PrecioVenta']); ?></td>
  <td><?php echo htmlspecialchars($p['Existencia']); ?></td>
</tr>
<?php } ?>

            <tr>
              <td scope="row">1</td>
              <td>Mouse Inalambrico</td>
              <td scope="row">$350</td>
              <td>12</td>
            </tr>
            <tr>
              <td scope="row">1</td>
              <td>Mouse Inalambrico</td>
              <td scope="row">$350</td>
              <td>12</td>
            </tr>
            <tr>
              <td scope="row">1</td>
              <td>Mouse Inalambrico</td>
              <td scope="row">$350</td>
              <td>12</td>
            </tr>
            <tr>
              <td scope="row">1</td>
              <td>Mouse Inalambrico</td>
              <td scope="row">$350</td>
              <td>12</td>
            </tr>
          </tbody>
        </table>
      </div>
      
      </div>
      <div class="col-md-4">
      <div class="card">
        <div class="card-header">
          Agregar Producto</div>
          <form action="" class="p-4" method="POST" action="registrar.php">
            <div class="mb3">
              <label class="form">Producto</label>
              <input type="text"  class="form-control" name="txtproducto" autofocus> 
            </div>
            <div class="mb3">
              <label class="form">PRECIO de Venta</label>
              <input type="text"  class="form-control" name="txtPrecio" autofocus> 
            </div>
            <div class="mb3">
              <label class="form">Existencias</label>
              <input type="text"  class="form-control" name="Existencias" autofocus> 
            </div>
            <div class="d-grid">
              <input type="hidden" name="oculto" value="1">
              <input type="submit" class="btn btn-primary" value="Registrar">
            </div>
          </form>
      </div>
  </div>
</div>

<?php include 'template/footer.php' ?>
