<?php
include 'conexion.php';
$productos = $conn->query("SELECT id, nombre, precio FROM productos ORDER BY nombre");

// Obtener correlativo
$ultimo = $conn->query("SELECT MAX(id) AS max_id FROM ingresos")->fetch_assoc();
$siguiente = $ultimo['max_id'] + 1;
?>

<div class="container-fluid p-3">
  <form id="formIngreso">
    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">Correlativo:</label>
        <input type="text" class="form-control" value="Ingreso #<?= $siguiente ?>" disabled>
      </div>
      <div class="col-md-4">
        <label for="ingreso-fecha" class="form-label">Fecha:</label>
        <input type="date" id="ingreso-fecha" class="form-control" required>
      </div>
    </div>

    <div class="row mb-3 align-items-end">
      <div class="col-md-6">
        <label for="ingreso-producto" class="form-label">Producto:</label>
        <select id="ingreso-producto" class="form-select">
          <option value="">-- Seleccione --</option>
          <?php while ($row = $productos->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>" data-precio="<?= $row['precio'] ?>">
              <?= $row['nombre'] ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label for="ingreso-cantidad" class="form-label">Cantidad:</label>
        <input type="number" id="ingreso-cantidad" class="form-control" min="1">
      </div>
      <div class="col-md-2 d-grid">
        <button type="button" id="btnAgregarProducto" class="btn btn-success">Agregar</button>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-hover text-center align-middle">
        <thead class="table-light">
          <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody id="tablaIngresoProductos">
          <!-- Productos agregados -->
        </tbody>
      </table>
    </div>

    <div class="d-grid mt-3">
      <button type="submit" class="btn btn-primary">Registrar Ingreso</button>
    </div>
  </form>
</div>




