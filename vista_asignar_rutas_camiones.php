<?php
// vista_asignar_rutas_camiones.php
require_once 'conexion.php';

// Obtener camiones
$camiones = $conn->query("SELECT * FROM camiones ORDER BY codigo_camion, placa");
// Obtener rutas
$rutas = $conn->query("SELECT * FROM rutas ORDER BY ruta");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Rutas a Camiones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Camiones</h3>
    <table class="table table-bordered table-hover" id="tablaCamionesAsignar" style="cursor:pointer;">
        <thead>
            <tr>
                <th>Código</th>
                <th>Placa</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Capacidad</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
        <?php while($camion = $camiones->fetch_assoc()): ?>
            <tr data-id="<?= $camion['id'] ?>" data-codigo="<?= htmlspecialchars($camion['codigo_camion']) ?>" data-placa="<?= htmlspecialchars($camion['placa']) ?>">
                <td><?= htmlspecialchars($camion['codigo_camion']) ?></td>
                <td><?= htmlspecialchars($camion['placa']) ?></td>
                <td><?= htmlspecialchars($camion['marca']) ?></td>
                <td><?= htmlspecialchars($camion['modelo']) ?></td>
                <td><?= htmlspecialchars($camion['capacidad']) ?></td>
                <td><?= htmlspecialchars($camion['estado']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Modal asignar rutas -->
<div class="modal fade" id="modalAsignarRutas" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formAsignarRutas">
        <div class="modal-header">
          <h5 class="modal-title" id="tituloModalAsignarRutas">Asignar rutas al camión</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="camion_id" id="camion_id">
          <div class="mb-2">
            <label><b>Rutas y días:</b></label>
            <div class="d-flex align-items-center mb-2 gap-2">
              <select id="selectRutaAgregar" class="form-select" style="max-width:250px;">
                <option value="">Selecciona una ruta</option>
                <?php foreach($rutas as $ruta): ?>
                  <option value="<?= $ruta['id'] ?>">
                    <?= htmlspecialchars($ruta['ruta']) ?> - <?= htmlspecialchars($ruta['descripcion']) ?> (<?= htmlspecialchars($ruta['distrito']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
              <button type="button" class="btn btn-success btn-sm" id="btnAgregarRuta">Agregar Ruta</button>
            </div>
                    <div class="table-responsive">
                      <table class="table table-sm align-middle text-center" id="tablaRutasAsignacion">
                        <thead>
                          <tr>
                            <th>Ruta</th>
                            <th>Día</th>
                            <th>Acción</th>
                          </tr>
                        </thead>
                        <tbody id="tbodyRutasAsignacion">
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
// Doble click para abrir modal y asignar rutas
const tabla = document.getElementById('tablaCamionesAsignar');
if (tabla) {
  tabla.querySelectorAll('tbody tr[data-id]').forEach(fila => {
    fila.addEventListener('dblclick', function(e) {
      document.getElementById('camion_id').value = this.getAttribute('data-id');
      // Mostrar info del camión en el título del modal
      const codigo = this.getAttribute('data-codigo');
      const placa = this.getAttribute('data-placa');
      document.getElementById('tituloModalAsignarRutas').textContent = `Asignar rutas al camión: ${codigo} (${placa})`;
      // Limpiar checks
      document.querySelectorAll('#formAsignarRutas input[type=checkbox]').forEach(cb => cb.checked = false);
      let modal = new bootstrap.Modal(document.getElementById('modalAsignarRutas'));
      modal.show();
    });
  });
}

// Botón Agregar Ruta
document.getElementById('btnAgregarRuta').onclick = function() {
  const select = document.getElementById('selectRutaAgregar');
  const rutaId = select.value;
  const rutaNombre = select.options[select.selectedIndex].text;
  if (!rutaId) return;
  // Evitar duplicados
  if (document.querySelector(`#tbodyRutasAsignacion tr[data-id='${rutaId}']`)) return;
  let tr = document.createElement('tr');
  tr.setAttribute('data-id', rutaId);
  tr.innerHTML = `<td>${rutaNombre}</td>` +
    Array.from({length:7}, (_,i)=>`<td><input type='checkbox' name='rutas[${rutaId}][${i+1}]' style='width:22px;height:22px;'></td>`).join('') +
    `<td><button type='button' class='btn btn-danger btn-sm btnQuitarRuta'>Quitar</button></td>`;
  document.getElementById('tbodyRutasAsignacion').appendChild(tr);
  // Evento quitar
  tr.querySelector('.btnQuitarRuta').onclick = function() { tr.remove(); };
};
// Botón quitar en rutas existentes
document.querySelectorAll('.btnQuitarRuta').forEach(btn => {
  btn.onclick = function() { this.closest('tr').remove(); };
});

// Guardar asignación (AJAX)
document.getElementById('formAsignarRutas').onsubmit = function(e) {
  e.preventDefault();
  const form = e.target;
  const data = new FormData(form);
  fetch('asignar_ruta_camion.php', {
    method: 'POST',
    body: data
  })
  .then(res => res.text())
  .then(msg => {
    alert(msg);
    bootstrap.Modal.getInstance(document.getElementById('modalAsignarRutas')).hide();
  });
};
</script>
</body>
</html>
