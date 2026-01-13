<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include 'conexion.php';

    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';

    $sql = "INSERT INTO estudiantes (nombre, correo) VALUES ('$nombre', '$correo')";

    if ($conn->query($sql) === TRUE) {
        echo "<p class='text-success'>Estudiante guardado correctamente.</p>";
    } else {
        echo "<p class='text-danger'>Error: " . $conn->error . "</p>";
    }

    $conn->close();
    exit;
}
?>

<div class="container my-5">
  <div class="card shadow-lg border-0 rounded mx-auto" style="max-width: 600px;">
    <!-- Encabezado de la tarjeta -->
    <div class="card-header bg-primary text-white text-center">
      <h3 class="mb-0">Crear Estudiante</h3>
    </div>

    <!-- Cuerpo centrado -->
    <div class="card-body d-flex justify-content-center align-items-center" style="min-height: 300px;">
      <div class="w-100" style="max-width: 400px;">
        <form id="formEstudiante">
          <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del estudiante:</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
          </div>

          <div class="mb-3">
            <label for="correo" class="form-label">Correo:</label>
            <input type="email" class="form-control" id="correo" name="correo" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">Guardar</button>
        </form>

        <div id="mensajeResultado" class="mt-3"></div>
      </div>
    </div>
  </div>
</div>


