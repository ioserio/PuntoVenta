<?php
// vista_inventarios.php
include 'conexion.php';
// Mostrar inventarios desde la nueva tabla 'inventarios'
$sql = "SELECT id, fecha FROM inventarios ORDER BY fecha DESC";
$result = $conn->query($sql);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0"><i class="bi bi-clipboard-data"></i> Inventarios realizados</h4>
  <div>
    <button class="btn btn-primary me-2" onclick="abrirModalNuevoInventario()">➕ Nuevo Inventario</button>
    <button class="btn btn-success" id="btnImprimirInventarios"><i class="bi bi-printer"></i> Imprimir</button>
  </div>
</div>
<div class="table-responsive">
  <table class="table table-striped table-bordered">
    <thead class="table-dark">
      <tr>
        <th><input type="checkbox" id="checkAllInventarios"></th>
        <th>ID</th>
        <th>Fecha</th>
        <th class="text-center">Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><input type="checkbox" class="check-inventario-realizado" data-id="<?= $row['id'] ?>"></td>
          <td><?= $row['id'] ?></td>
          <td><?= $row['fecha'] ?></td>
          <td class="text-center">
            <button class="btn btn-sm btn-info" onclick="verDetalleInventario(<?= $row['id'] ?>)">Ver Detalle</button>
            <button class="btn btn-sm btn-danger ms-1" onclick="eliminarInventarioRealizado(<?= $row['id'] ?>)">Eliminar</button>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<!-- Modal para nuevo inventario -->
<div class="modal fade" id="modalNuevoInventario" tabindex="-1" aria-labelledby="modalNuevoInventarioLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalNuevoInventarioLabel">Nuevo Inventario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="formNuevoInventario">
          <div class="mb-3">
            <label for="fechaInventario" class="form-label">Fecha de inventario</label>
            <input type="date" class="form-control" id="fechaInventario" name="fecha" value="<?= date('Y-m-d') ?>">
          </div>
          <div class="table-responsive">
            <table class="table table-bordered align-middle">
              <thead class="table-light">
                <tr>
                  <th>Producto</th>
                  <th>Stock real</th>
                  <th>Cantidad física</th>
                  <th>Sobra / Falta</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $productos = $conn->query("SELECT id, nombre, stock, precio FROM productos ORDER BY nombre ASC");
                while ($prod = $productos->fetch_assoc()): ?>
                  <tr>
                    <td><?= htmlspecialchars($prod['nombre']) ?></td>
                    <td class="stock-real" data-id="<?= $prod['id'] ?>"><?= $prod['stock'] ?></td>
                    <td>
                      <input type="number" min="0" class="form-control cantidad-fisica" name="cantidad_fisica[<?= $prod['id'] ?>]" data-id="<?= $prod['id'] ?>" data-precio="<?= $prod['precio'] ?>" value="" autocomplete="off">
                    </td>
                    <td class="diferencia" id="dif-<?= $prod['id'] ?>"></td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
          <div class="row mt-3">
            <div class="col-md-6">
              <div class="alert alert-success py-2 mb-1">Total Sobra (S/): <span id="totalSobra">0.00</span></div>
            </div>
            <div class="col-md-6">
              <div class="alert alert-danger py-2 mb-1">Total Falta (S/): <span id="totalFalta">0.00</span></div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-success" id="btnGuardarInventario">Guardar Inventario</button>
      </div>
    </div>
  </div>
</div>
</div>

<!-- Modal para ver y editar inventario realizado -->
<div class="modal fade" id="modalDetalleInventario" tabindex="-1" aria-labelledby="modalDetalleInventarioLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDetalleInventarioLabel">Detalle de Inventario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="contenidoDetalleInventario">
        <!-- Aquí se cargará el detalle del inventario por AJAX -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" id="btnEditarInventario">Modificar Inventario</button>
        <button type="button" class="btn btn-success d-none" id="btnGuardarCambiosInventario">Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>