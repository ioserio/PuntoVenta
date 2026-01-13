<?php
require_once 'conexion.php';
$vendedores = $conn->query("SELECT * FROM vendedores ORDER BY id DESC");
?>
<div class="container mt-3">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h3 class="mb-0">Vendedores</h3>
    <button class="btn btn-success" id="btnNuevoVendedor">+ Nuevo Vendedor</button>
  </div>
  <div class="table-responsive">
    <table class="table table-bordered align-middle" id="tablaVendedores" style="user-select: none;">
      <thead class="table-light">
        <tr>
          <th style="display:none;">ID</th>
          <th>Código</th>
          <th>Nombres</th>
          <th>Tipo Doc.</th>
          <th>Documento</th>
          <th>Estado</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php while($v = $vendedores->fetch_assoc()): ?>
        <tr data-id="<?= $v['id'] ?>">
          <td style="display:none;"><?= $v['id'] ?></td>
          <td><?= htmlspecialchars($v['codigo']) ?></td>
          <td><?= htmlspecialchars($v['nombres']) ?></td>
          <td data-value="<?= htmlspecialchars($v['tipo_documento']) ?>"><?= htmlspecialchars($v['tipo_documento']) ?></td>
          <td><?= htmlspecialchars($v['documento']) ?></td>
          <td data-value="<?= htmlspecialchars($v['estado']) ?>"><?= htmlspecialchars($v['estado']) ?></td>
          <td>
            <button class="btn btn-primary btn-sm btnEditarVendedor">Editar</button>
            <button class="btn btn-danger btn-sm btnEliminarVendedor">Eliminar</button>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal vendedor -->
<div class="modal fade" id="modalVendedor" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formVendedor">
        <div class="modal-header">
          <h5 class="modal-title" id="tituloModalVendedor">Nuevo Vendedor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="vendedor_id">
          <div class="mb-2">
            <label>Código:</label>
            <input type="text" class="form-control" name="codigo" id="vendedor_codigo" required>
          </div>
          <div class="mb-2">
            <label>Nombres:</label>
            <input type="text" class="form-control" name="nombres" id="vendedor_nombres" required>
          </div>
          <div class="mb-2">
            <label>Tipo de documento:</label>
            <select class="form-select" name="tipo_documento" id="vendedor_tipo_documento" required>
              <option value="DNI">DNI</option>
              <option value="RUC">RUC</option>
            </select>
          </div>
          <div class="mb-2">
            <label>Documento:</label>
            <input type="text" class="form-control" name="documento" id="vendedor_documento" required>
          </div>
          <div class="mb-2">
            <label>Estado:</label>
            <select class="form-select" name="estado" id="vendedor_estado">
              <option value="activo">Activo</option>
              <option value="inactivo">Inactivo</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

