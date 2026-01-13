<?php
// vista_vendedores_rutas.php
include 'conexion.php';

// Obtener vendedores
$vendedores = $conn->query("SELECT * FROM vendedores");
// Obtener rutas
$rutas = $conn->query("SELECT * FROM rutas");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Ruta a Vendedor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Vendedores</h2>
    <table class="table table-bordered" id="tablaVendedores">
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Nombres</th>
                <th>Documento</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
        <?php while($v = $vendedores->fetch_assoc()): ?>
            <tr data-id="<?php echo $v['id']; ?>" data-codigo="<?php echo htmlspecialchars($v['codigo']); ?>" data-nombres="<?php echo htmlspecialchars($v['nombres']); ?>" style="cursor:pointer;">
                <td><?php echo $v['id']; ?></td>
                <td><?php echo $v['codigo']; ?></td>
                <td><?php echo $v['nombres']; ?></td>
                <td><?php echo $v['documento']; ?></td>
                <td><?php echo $v['estado']; ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>


<!-- Modal asignar rutas -->
<div class="modal fade" id="modalAsignarRutasVendedor" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formAsignarRutasVendedor">
        <div class="modal-header">
          <h5 class="modal-title" id="tituloModalAsignarRutasVendedor">Asignar rutas al vendedor</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="vendedor_id" id="vendedor_id">
          <div class="mb-2">
            <label><b>Rutas y días:</b></label>
            <div class="d-flex align-items-center mb-2 gap-2">
              <select id="selectRutaAgregarVendedor" class="form-select" style="max-width:250px;">
                <option value="">Selecciona una ruta</option>
                <?php $rutas2 = $conn->query("SELECT * FROM rutas"); foreach($rutas2 as $ruta): ?>
                  <option value="<?= $ruta['id'] ?>">
                    <?= htmlspecialchars($ruta['ruta']) ?> - <?= htmlspecialchars($ruta['descripcion']) ?> (<?= htmlspecialchars($ruta['distrito']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
              <button type="button" class="btn btn-success btn-sm" id="btnAgregarRutaVendedor">Agregar Ruta</button>
            </div>
            <div class="table-responsive">
              <table class="table table-sm align-middle text-center" id="tablaRutasAsignacionVendedor">
                <thead>
                  <tr>
                    <th>Ruta</th>
                    <th>Día</th>
                    <th>Acción</th>
                  </tr>
                </thead>
                <tbody id="tbodyRutasAsignacionVendedor">
                  <!-- La tabla inicia vacía, las filas se agregan dinámicamente con JS -->
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar asignación</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Forzar que el modal se abra usando la API de Bootstrap 5
document.addEventListener('DOMContentLoaded', function() {
  const tabla = document.getElementById('tablaVendedores');
  if (tabla) {
    tabla.addEventListener('click', function(e) {
      let tr = e.target.closest('tr[data-id]');
      if (tr) {
        // Cargar datos del vendedor en el modal
        document.getElementById('vendedor_id').value = tr.getAttribute('data-id');
        document.getElementById('tituloModalAsignarRutasVendedor').textContent = 'Asignar rutas a ' + tr.getAttribute('data-nombres');
        // Mostrar el modal usando Bootstrap 5
        const modal = new bootstrap.Modal(document.getElementById('modalAsignarRutasVendedor'));
        modal.show();
      }
    });
  }
});
</script>
<script src="assets/js/vendedores_rutas.js"></script>
</body>
</html>
