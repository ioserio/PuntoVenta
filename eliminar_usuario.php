<?php
include 'conexion.php';
if (!empty($_POST['id'])) {
  $id = intval($_POST['id']);
  $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
  $stmt->bind_param("i", $id);
  if ($stmt->execute()) echo "Usuario eliminado.";
  else echo "Error al eliminar.";
  $stmt->close();
}
?>



