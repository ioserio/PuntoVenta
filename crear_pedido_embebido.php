<!-- Modal para crear nuevo pedido -->
<div class="modal fade" id="modalPedido" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="pedidoForm" autocomplete="off">
        <div class="modal-header">
          <h5 class="modal-title">Nuevo Pedido</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

          <!-- TU FORMULARIO ORIGINAL AQUÍ ABAJO, SIN CAMBIOS -->

          <div class="row mb-3">
            <div class="col">
              <label class="form-label">Cliente</label>
              <select id="cliente" class="form-select" required>
                <option value="">Seleccione un cliente</option>
                <?php
                include 'conexion.php';
                $res = $conn->query("SELECT id, nombres FROM clientes ORDER BY nombres");
                while ($row = $res->fetch_assoc()) {
                  echo "<option value='{$row['id']}'>{$row['nombres']}</option>";
                }
                ?>
              </select>
            </div>
            <div class="col">
              <label class="form-label">Vendedor</label>
              <select id="vendedor" class="form-select" required>
                <option value="">Seleccione un vendedor</option>
                <?php
                $res = $conn->query("SELECT id, codigo, nombres FROM vendedores ORDER BY nombres");
                while ($row = $res->fetch_assoc()) {
                  $label = $row['codigo'] . ' - ' . $row['nombres'];
                  echo "<option value='{$row['id']}'>$label</option>";
                }
                ?>
              </select>
            </div>
            <div class="col">
              <label class="form-label">Fecha</label>
              <input type="date" id="fecha" class="form-control" required>
            </div>
          </div>
          <div class="row mb-2">
            <div class="col-5">
              <label class="form-label">Producto</label>
              <select id="producto" class="form-select">
                <option value="">Seleccione un producto</option>
                <?php
                $res = $conn->query("SELECT id, nombre, precio, stock FROM productos ORDER BY nombre");
                while ($row = $res->fetch_assoc()) {
                  echo "<option value='{$row['id']}' data-precio='{$row['precio']}' data-stock='{$row['stock']}'>
                          {$row['nombre']} (Stock: {$row['stock']})
                        </option>";
                }
                ?>
              </select>
            </div>
            <div class="col-3">
              <label class="form-label">Cantidad</label>
              <input type="number" id="cantidad" class="form-control" min="1">
            </div>
            <div class="col-4 d-flex align-items-end">
              <button type="button" class="btn btn-primary w-100" id="agregarProducto">Agregar Producto</button>
            </div>
          </div>
          <div class="mt-3">
            <table class="table" id="tablaProductos">
              <thead>
                <tr>
                  <th>Producto</th>
                  <th>Cantidad</th>
                  <th>Precio</th>
                  <th>Total</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
            <div class="text-end">
              <strong>Total Pedido: S/ <span id="totalPedido">0.00</span></strong>
            </div>
            <div id="mensajePedido" class="mt-2"></div>
          </div>
          <!-- FIN DE TU FORMULARIO ORIGINAL -->

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-success" id="confirmarPedido">Confirmar Pedido</button>
        </div>
      </form>
    </div>
  </div>
</div>





