<?php
include 'conexion.php';
?>
<!-- Botón para abrir el modal, colócalo arriba de la tabla -->
<div class="d-flex justify-content-end mb-3">
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearUsuario">
    Crear Usuario
  </button>
</div>

  <div class="card shadow-lg border-0 rounded">
    <div class="card-header bg-primary text-white text-center">
      <h4 class="mb-0">Usuarios Registrados</h4>
    </div>
    <div class="card-body">
      <div id="mensajeAccionUsuario" class="mb-3"></div>
      <div class="table-responsive">
        <table class='table table-bordered table-striped table-hover align-middle'>
          <thead>
            <tr class="text-center">
              <th>ID</th>
              <th>Usuario</th>
              <th>Correo</th>
              <th>Clave</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $sql = "SELECT * FROM usuarios";
            $resultado = $conn->query($sql);
            if ($resultado->num_rows > 0) {
              while ($usu = $resultado->fetch_assoc()) {
                echo "<tr data-id='{$usu['id']}' class='text-center'>";
                echo "  <td>{$usu['id']}</td>";
                echo "  <td>{$usu['usuario']}</td>";
                echo "  <td>{$usu['correo']}</td>";
                echo "  <td>{$usu['clave']}</td>";
                echo "  <td>
                  <button class='btn btn-warning btn-sm editar-usu-btn me-1'>Editar</button>
                  <button class='btn btn-danger btn-sm eliminar-usu-btn'>Eliminar</button>
                </td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='4' class='text-center text-muted'>No hay registros disponibles.</td></tr>";
            }
            $conn->close();
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal para crear usuario -->
<div class="modal fade" id="modalCrearUsuario" tabindex="-1" aria-labelledby="modalCrearUsuarioLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formCrearUsuario" autocomplete="off">
        <div class="modal-header">
          <h5 class="modal-title" id="modalCrearUsuarioLabel">Nuevo Usuario</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div id="mensajeUsuario"></div>
          <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" class="form-control" name="usuario" id="usuario" required>
          </div>
          <div class="mb-3">
            <label for="correo" class="form-label">Correo</label>
            <input type="email" class="form-control" name="correo" id="correo" required>
          </div>
          <div class="mb-3">
            <label for="clave" class="form-label">Clave</label>
            <input type="password" class="form-control" name="clave" id="clave" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-success">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>
