<?php
include 'conexion.php';

$pedido_id = $_GET['id'] ?? 0;

// Datos del pedido
$pedido = $conn->query("SELECT * FROM pedidos WHERE id = $pedido_id")->fetch_assoc();
$cliente_id = $pedido['cliente_id'];

// Productos del pedido
$productos = $conn->query("SELECT dp.*, pr.nombre FROM detalle_pedidos dp JOIN productos pr ON dp.producto_id = pr.id WHERE dp.pedido_id = $pedido_id");

// Todos los productos para el select
$productos_todos = $conn->query("SELECT id, nombre FROM productos");
$opciones_productos = "";
while ($prod = $productos_todos->fetch_assoc()) {
  $opciones_productos .= "<option value='{$prod['id']}'>{$prod['nombre']}</option>";
}
?>

<div class="modal-header">
  <h5 class="modal-title">📝 Detalle del Pedido #<?= $pedido_id ?></h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
  <form id="formEditarPedido">
    <input type="hidden" name="pedido_id" value="<?= $pedido_id ?>">


    <div class="mb-3">
      <label>Cliente</label>
      <select class="form-select" name="cliente_id">
        <?php
        $clientes = $conn->query("SELECT id, nombres FROM clientes");
        while ($c = $clientes->fetch_assoc()) {
          $selected = $c['id'] == $cliente_id ? 'selected' : '';
          echo "<option value='{$c['id']}' $selected>{$c['nombres']}</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Vendedor</label>
      <select class="form-select" name="vendedor_id">
        <?php
        $vendedores = $conn->query("SELECT id, codigo, nombres FROM vendedores");
        $pedido_vendedor = isset($pedido['vendedor_id']) ? $pedido['vendedor_id'] : '';
        while ($v = $vendedores->fetch_assoc()) {
          $selected = $v['id'] == $pedido_vendedor ? 'selected' : '';
          $label = $v['codigo'] . ' - ' . $v['nombres'];
          echo "<option value='{$v['id']}' $selected>$label</option>";
        }
        ?>
      </select>
    </div>

    <table class="table table-bordered" id="editar-tablaProductos">
      <thead class="table-dark">
        <tr>
          <th>Producto</th>
          <th>Cantidad</th>
          <th>Precio (S/)</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($p = $productos->fetch_assoc()): ?>
          <tr>
            <td>
              <input type="hidden" name="producto_id[]" value="<?= $p['producto_id'] ?>">
              <input type="hidden" name="cantidad_original[]" value="<?= $p['cantidad'] ?>">
              <input type="text" class="form-control" value="<?= $p['nombre'] ?>" readonly>
            </td>
            <td><input type="number" name="cantidad[]" class="form-control" value="<?= $p['cantidad'] ?>" min="1"></td>
            <td><input type="number" name="precio[]" class="form-control" value="<?= $p['precio'] ?>" step="0.01" min="0"></td>
            <td><button type="button" class="btn btn-danger btn-sm eliminar-producto">🗑</button></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <button type="button" class="btn btn-outline-primary btn-sm" id="editar-agregarProducto">+ Agregar Producto</button>

    <div class="mt-3 text-end">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      <button type="submit" class="btn btn-success">Guardar Cambios</button>
    </div>
  </form>

  <template id="editar-templateProducto">
    <tr>
      <td>
        <select name="producto_id[]" class="form-select producto-select">
          <option value="">Seleccione</option>
          <?= $opciones_productos ?>
        </select>
      </td>
      <td><input type="number" name="cantidad[]" class="form-control" value="1" min="1"></td>
      <td><input type="number" name="precio[]" class="form-control" step="0.01" min="0"></td>
      <td><button type="button" class="btn btn-danger btn-sm eliminar-producto">🗑</button></td>
    </tr>
  </template>
</div>
