<?php
include 'conexion.php';
?>

<div class="container my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Lista de Clientes</h3>
    <!-- Botón para abrir el modal -->
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCrearCliente">
      ➕ Crear Cliente
    </button>
 </div>
<!-- Incluir JS para funcionalidad de edición y guardado -->


  <div class="card shadow-lg border-0 rounded">
    <div class="card-header bg-primary text-white text-center">
      <h4 class="mb-0">Clientes Registrados</h4>
    </div>
    <div class="card-body">
      <div id="mensajeAccionCliente" class="mb-3"></div>
      <div class="table-responsive">
        <table class='table table-bordered table-striped table-hover align-middle'>
          <thead>
            <tr class="text-center">
              <th>Código</th>
              <th>Nombres</th>
              <th>Ruta</th>
              <th>Tipo Documento</th>
              <th>Documento</th>
              <th>Dirección</th>
              <th>Distrito</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM clientes";
            $resultado = $conn->query($sql);
            if ($resultado->num_rows > 0) {
              while ($cli = $resultado->fetch_assoc()) {
                echo "<tr data-id='{$cli['id']}' class='text-center'>";
                echo "  <td>{$cli['codigo']}</td>";
                echo "  <td>{$cli['nombres']}</td>";
                // Mostrar la ruta directamente del campo en la tabla clientes
                echo "  <td>{$cli['ruta']}</td>";
                echo "  <td>{$cli['tipo_documento']}</td>";
                echo "  <td>{$cli['documento']}</td>";
                echo "  <td>{$cli['direccion']}</td>";
                echo "  <td>{$cli['distrito']}</td>";
                echo "  <td>
                  <button class='btn btn-warning btn-sm editar-cli-btn me-1'>Editar</button>
                  <button class='btn btn-danger btn-sm eliminar-cli-btn'>Eliminar</button>
                </td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='7' class='text-center text-muted'>No hay registros disponibles.</td></tr>";
            }
            $conn->close();
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


<!-- Modal para Crear Cliente -->
<div class="modal fade" id="modalCrearCliente" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formCrearCliente" method="post" class="modal-content" autocomplete="off">
      <div class="modal-header">
        <h5 class="modal-title">Nuevo Cliente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div id="mensajeCliente"></div>
        <div class="mb-3">
          <label class="form-label">Nombres</label>
          <input type="text" name="nombres" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Tipo de Documento</label>
          <select name="tipo_documento" class="form-control" required>
            <option value="DNI">DNI</option>
            <option value="RUC">RUC</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Documento</label>
          <input type="text" name="documento" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Dirección</label>
          <input type="text" name="direccion" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Distrito</label>
          <select name="distrito" class="form-control" required>
            <option value="">Selecciona un distrito</option>
            <?php
            $distritos = [
              'Ancón','Ate','Barranco','Breña','Carabayllo','Chaclacayo','Chorrillos','Cieneguilla','Comas','El Agustino','Independencia','Jesús María','La Molina','La Victoria','Lima','Lince','Los Olivos','Lurigancho','Lurín','Magdalena del Mar','Miraflores','Pachacámac','Pucusana','Pueblo Libre','Puente Piedra','Punta Hermosa','Punta Negra','Rímac','San Bartolo','San Borja','San Isidro','San Juan de Lurigancho','San Juan de Miraflores','San Luis','San Martín de Porres','San Miguel','Santa Anita','Santa María del Mar','Santa Rosa','Santiago de Surco','Surquillo','Villa El Salvador','Villa María del Triunfo'
            ];
            foreach ($distritos as $d): ?>
              <option value="<?= $d ?>"><?= $d ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Ruta</label>
          <input type="text" name="ruta" class="form-control" id="inputRutaClienteNuevo" required placeholder="Ingrese el número de ruta">
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </div>
    </form>
  </div>
</div>
