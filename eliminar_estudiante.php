<?php
include 'conexion.php';

$id = $_POST['id'];
$stmt = $conn->prepare("DELETE FROM estudiantes WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
  echo '<p class="text-success">Estudiante eliminado correctamente.</p>';
} else {
  echo '<p class="text-danger">Error al eliminar estudiante.</p>';
}

$stmt->close();
$conn->close();
?>
