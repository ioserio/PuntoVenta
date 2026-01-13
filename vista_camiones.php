
<?php
include 'conexion.php';
?>
<div class="d-flex justify-content-end mb-3">
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCrearCamion">+ Crear Camión</button>
</div>
<div id="tablaCamionesContainer">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Código</th>
        <th>Placa</th>
        <th>Marca</th>
        <th>Modelo</th>
        <th>Capacidad</th>
        <th>Estado</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = $conn->query("SELECT * FROM camiones");
      while ($row = $res->fetch_assoc()) {
        echo "<tr data-id='{$row['id']}'>";
        echo "<td>{$row['codigo_camion']}</td>";
        echo "<td>{$row['placa']}</td>";
        echo "<td>{$row['marca']}</td>";
        echo "<td>{$row['modelo']}</td>";
        echo "<td>{$row['capacidad']}</td>";
        echo "<td>{$row['estado']}</td>";
        echo "<td>
                <button class='btn btn-warning btn-sm editar-camion-btn me-1'>Editar</button>
                <button class='btn btn-danger btn-sm eliminar-camion-btn'>Eliminar</button>
              </td>";
        echo "</tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<!-- Modal para crear camión -->
<div class="modal fade" id="modalCrearCamion" tabindex="-1">
  <div class="modal-dialog">
    <form id="formCrearCamion" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Crear Camión</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label>Código Camión</label>
          <input type="number" name="codigo_camion" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Placa</label>
          <input type="text" name="placa" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Marca</label>
          <input type="text" name="marca" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Modelo</label>
          <input type="text" name="modelo" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Capacidad</label>
          <input type="number" name="capacidad" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Estado</label>
          <select name="estado" class="form-control" required>
            <option value="activo">Activo</option>
            <option value="inactivo">Inactivo</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Guardar</button>
      </div>
    </form>
  </div>
</div>