
<?php
include 'conexion.php';
// Obtener rutas
$sql = "SELECT * FROM rutas";
$resultado = $conn->query($sql);

// Distritos de Lima
$distritos = [
  'Ancón','Ate','Barranco','Breña','Carabayllo','Chaclacayo','Chorrillos','Cieneguilla','Comas','El Agustino','Independencia','Jesús María','La Molina','La Victoria','Lima','Lince','Los Olivos','Lurigancho','Lurín','Magdalena del Mar','Miraflores','Pachacámac','Pucusana','Pueblo Libre','Puente Piedra','Punta Hermosa','Punta Negra','Rímac','San Bartolo','San Borja','San Isidro','San Juan de Lurigancho','San Juan de Miraflores','San Luis','San Martín de Porres','San Miguel','Santa Anita','Santa María del Mar','Santa Rosa','Santiago de Surco','Surquillo','Villa El Salvador','Villa María del Triunfo'
];
?>

<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"></h3>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCrearRuta">➕ Crear Ruta</button>
  </div>

  <div class="card shadow-lg border-0 rounded">
    <div class="card-header bg-primary text-white text-center">
      <h4 class="mb-0">Rutas Registradas</h4>
    </div>
    <div class="card-body">
      <div id="mensajeAccionRuta" class="mb-3"></div>
      <div class="table-responsive">
        <table class='table table-bordered table-striped table-hover align-middle'>
          <thead>
            <tr class="text-center">
              <th>Ruta</th>
              <th>Descripción</th>
              <th>Distrito</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($resultado && $resultado->num_rows > 0) {
              while ($ruta = $resultado->fetch_assoc()) {
                echo "<tr class='text-center' data-id='{$ruta['id']}'>";
                echo "  <td>{$ruta['ruta']}</td>";
                echo "  <td>{$ruta['descripcion']}</td>";
                echo "  <td>{$ruta['distrito']}</td>";
                echo "  <td>";
                echo "    <button class='btn btn-warning btn-sm editar-ruta-btn me-1'>Editar</button>";
                echo "    <button class='btn btn-danger btn-sm eliminar-ruta-btn'>Eliminar</button>";
                echo "  </td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='4' class='text-center text-muted'>No hay rutas registradas.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal para Crear Ruta -->
<div class="modal fade" id="modalCrearRuta" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formCrearRuta" class="modal-content" autocomplete="off">
      <div class="modal-header">
        <h5 class="modal-title">Nueva Ruta</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="mensajeRuta"></div>
        <div class="mb-3">
          <label class="form-label">Ruta</label>
          <input type="text" name="ruta" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Descripción</label>
          <input type="text" name="descripcion" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Distrito</label>
          <select name="distrito" class="form-control" required>
            <option value="">Selecciona un distrito</option>
            <?php foreach ($distritos as $d): ?>
              <option value="<?= $d ?>"><?= $d ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Guardar</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>
