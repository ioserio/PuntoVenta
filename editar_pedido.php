<?php
include 'conexion.php';

$pedido_id = $_GET['id'] ?? 0;

// Obtener datos del pedido
$stmt = $conn->prepare("SELECT cliente_id, fecha FROM pedidos WHERE id = ?");
$stmt->bind_param("i", $pedido_id);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Obtener productos del pedido
$stmt = $conn->prepare("
  SELECT dp.id, dp.cantidad, dp.precio, p.nombre, p.id as producto_id
  FROM detalle_pedidos dp
  JOIN productos p ON dp.producto_id = p.id
  WHERE dp.pedido_id = ?
");
$stmt->bind_param("i", $pedido_id);
$stmt->execute();
$productos = $stmt->get_result();
?>

<form id="formEditarPedido">
  <input type="hidden" id="pedido_id" value="<?= $pedido_id ?>">


  <div class="row mb-3">
    <div class="col-md-4">
      <label for="cliente" class="form-label">Cliente</label>
      <select id="cliente" class="form-select" disabled required>
        <option value="">Seleccione un cliente</option>
        <?php
        $clientes = $conn->query("SELECT id, nombres FROM clientes");
        while ($c = $clientes->fetch_assoc()) {
          $selected = ($c['id'] == $pedido['cliente_id']) ? 'selected' : '';
          echo "<option value='{$c['id']}' $selected>{$c['nombres']}</option>";
        }
        ?>
      </select>
    </div>
    <div class="col-md-4">
      <label for="vendedor" class="form-label">Vendedor</label>
      <select id="vendedor" class="form-select" disabled required>
        <option value="">Seleccione un vendedor</option>
        <?php
        $vendedores = $conn->query("SELECT id, codigo, nombres FROM vendedores");
        $pedido_vendedor = isset($pedido['vendedor_id']) ? $pedido['vendedor_id'] : '';
        while ($v = $vendedores->fetch_assoc()) {
          $selected = ($v['id'] == $pedido_vendedor) ? 'selected' : '';
          $label = $v['codigo'] . ' - ' . $v['nombres'];
          echo "<option value='{$v['id']}' $selected>$label</option>";
        }
        ?>
      </select>
    </div>
    <div class="col-md-4">
      <label for="fecha" class="form-label">Fecha</label>
      <input type="date" id="fecha" class="form-control" value="<?= $pedido['fecha'] ?>" disabled required>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle" id="tablaDetalle">
      <thead class="table-light">
        <tr>
          <th>Producto</th>
          <th>Cantidad</th>
          <th>Precio</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($p = $productos->fetch_assoc()) { ?>
        <tr>
          <td>
            <select class="form-select producto" disabled>
              <?php
              $prodList = $conn->query("SELECT id, nombre FROM productos");
              while ($pr = $prodList->fetch_assoc()) {
                $sel = ($pr['id'] == $p['producto_id']) ? 'selected' : '';
                echo "<option value='{$pr['id']}' $sel>{$pr['nombre']}</option>";
              }
              ?>
            </select>
          </td>
          <td><input type="number" class="form-control cantidad" value="<?= $p['cantidad'] ?>" disabled></td>
          <td><input type="number" class="form-control precio" value="<?= $p['precio'] ?>" step="0.01" disabled></td>
          <td><input type="text" class="form-control total" value="<?= number_format($p['cantidad'] * $p['precio'], 2) ?>" readonly></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between mt-3">
    <h5>Total: <span id="totalPedidoEditado" class="text-success fw-bold">0.00</span> S/</h5>
    <div>
      <button type="button" id="btnEditar" class="btn btn-warning">🛠 Editar Pedido</button>
      <button type="submit" class="btn btn-success d-none" id="btnGuardarCambios">💾 Guardar Cambios</button>
    </div>
  </div>
</form>

<script>
function actualizarTotalEditado() {
  let total = 0;
  document.querySelectorAll('#tablaDetalle tbody tr').forEach(fila => {
    const cantidad = parseFloat(fila.querySelector('.cantidad').value) || 0;
    const precio = parseFloat(fila.querySelector('.precio').value) || 0;
    const subtotal = (cantidad * precio).toFixed(2);
    fila.querySelector('.total').value = subtotal;
    total += parseFloat(subtotal);
  });
  document.getElementById('totalPedidoEditado').innerText = total.toFixed(2);
}

document.getElementById('btnEditar').onclick = () => {
  document.querySelectorAll('#formEditarPedido select, #formEditarPedido input').forEach(el => {
    el.removeAttribute('disabled');
  });
  // Solo permitir editar vendedor si lo deseas:
  // document.getElementById('vendedor').removeAttribute('disabled');
  document.getElementById('btnEditar').classList.add('d-none');
  document.getElementById('btnGuardarCambios').classList.remove('d-none');
};

document.querySelectorAll('.cantidad, .precio').forEach(input => {
  input.addEventListener('input', actualizarTotalEditado);
});

document.getElementById('formEditarPedido').onsubmit = function (e) {
  e.preventDefault();


  const cliente = document.getElementById('cliente').value;
  const vendedor = document.getElementById('vendedor')?.value;
  const fecha = document.getElementById('fecha').value;
  const pedido_id = document.getElementById('pedido_id').value;

  const detalle = [];
  document.querySelectorAll('#tablaDetalle tbody tr').forEach(fila => {
    const producto = fila.querySelector('.producto').value;
    const cantidad = fila.querySelector('.cantidad').value;
    const precio = fila.querySelector('.precio').value;
    detalle.push({ producto, cantidad, precio });
  });

  const datos = new FormData();
  datos.append('pedido_id', pedido_id);
  datos.append('cliente_id', cliente);
  datos.append('vendedor_id', vendedor);
  datos.append('fecha', fecha);
  datos.append('productos', JSON.stringify(detalle));

  fetch('actualizar_pedido.php', {
    method: 'POST',
    body: datos
  })
  .then(res => res.text())
  .then(msg => {
    alert(msg);
    const modal = bootstrap.Modal.getInstance(document.getElementById('modalDetalle'));
    modal.hide();
    if (typeof loadPHPContent === 'function') {
      loadPHPContent('vista_pedidos.php');
    }
  });
};

actualizarTotalEditado();
</script>
