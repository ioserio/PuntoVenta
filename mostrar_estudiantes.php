<?php
include 'conexion.php';

$sql = "SELECT * FROM estudiantes";
$resultado = $conn->query($sql);

echo '<div class="container my-4">';
echo '<div class="card shadow-lg border-0 rounded">';
echo '<div class="card-header bg-primary text-white text-center">';
echo '<h4 class="mb-0">Lista de estudiantes</h4>';
echo '</div>';
echo '<div class="card-body">';
echo '<div id="mensajeAccionEstudiante" class="mb-3"></div>'; // ID actualizado

echo '<div class="table-responsive">';
echo "<table class='table table-bordered table-striped table-hover align-middle'>";
echo "<thead class='table-light text-center'><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Acciones</th></tr></thead>";
echo "<tbody>";

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr class='text-center' data-id='{$fila['id']}'>";
        echo "<td>{$fila['id']}</td>";
        echo "<td class='campo-nombre'><span class='texto'>{$fila['nombre']}</span></td>";
        echo "<td class='campo-correo'><span class='texto'>{$fila['correo']}</span></td>";
        echo "<td>
                <button class='btn btn-warning btn-sm editar-est-btn'>Editar</button>
                <button class='btn btn-success btn-sm guardar-est-btn d-none'>Guardar</button>
                <button class='btn btn-danger btn-sm eliminar-est-btn'>Eliminar</button>
              </td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4' class='text-center text-muted'>No hay registros disponibles.</td></tr>";
}

echo "</tbody></table></div>";
echo '</div>';
echo '</div>';
echo '</div>';

$conn->close();
?>



