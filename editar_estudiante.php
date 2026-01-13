<?php
include 'conexion.php';

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];

$stmt = $conn->prepare("UPDATE estudiantes SET nombre=?, correo=? WHERE id=?");
$stmt->bind_param("ssi", $nombre, $correo, $id);

if ($stmt->execute()) {
  echo '<p class="text-success">Estudiante actualizado correctamente.</p>';
} else {
  echo '<p class="text-danger">Error al actualizar estudiante.</p>';
}

$stmt->close();
$conn->close();
?>
