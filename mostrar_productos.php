<?php
include 'conexion.php';

$sql = "
  SELECT id, nombre, precio, stock
  FROM productos
  ORDER BY id ASC
";
$resultado = $conn->query($sql);
?>

<!-- Título y botón -->
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0"><i class="bi bi-box"></i> Lista de Productos</h4>
  <button class="btn btn-primary" onclick="abrirModalCrearProducto()">➕ Crear Producto</button>
</div>

<!-- Tabla de productos -->
<div class="table-responsive">
  <table class="table table-striped table-bordered">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Stock Real</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($fila = $resultado->fetch_assoc()): ?>
        <tr data-id="<?= $fila['id'] ?>">
          <td><?= $fila['id'] ?></td>
          <td class="campo-nombre">
            <span class="texto"><?= $fila['nombre'] ?></span>
            <input type="text" class="form-control d-none" value="<?= $fila['nombre'] ?>">
          </td>
          <td class="campo-precio">
            <span class="texto"><?= number_format($fila['precio'], 2) ?></span>
            <input type="number" step="0.01" class="form-control d-none" value="<?= $fila['precio'] ?>">
          </td>
          <td><?= $fila['stock'] ?></td>
          <td>
            <button class="btn btn-sm btn-warning editar-prod-btn">Editar</button>
            <button class="btn btn-sm btn-success guardar-prod-btn d-none">Guardar</button>
            <button class="btn btn-sm btn-danger eliminar-prod-btn">Eliminar</button>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Mensaje de acciones -->
<div id="mensajeAccionProducto" class="mt-3"></div>

<!-- Modal Crear Producto -->
<div class="modal fade" id="modalCrearProducto" tabindex="-1" aria-labelledby="modalCrearProductoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formCrearProducto">
        <div class="modal-header">
          <h5 class="modal-title" id="modalCrearProductoLabel">Crear Producto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="nombreProducto" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombreProducto" name="nombre" required autocomplete="off">
          </div>
          <div class="mb-3">
            <label for="precioProducto" class="form-label">Precio</label>
            <input type="number" step="0.01" class="form-control" id="precioProducto" name="precio" required autocomplete="off">
          </div>
          <div class="mb-3">
            <label for="stockProducto" class="form-label">Stock Inicial</label>
            <input type="number" min="0" class="form-control" id="stockProducto" name="stock" required autocomplete="off">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Crear</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Script -->
<script src="productos.js"></script>






