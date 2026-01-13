<?php
include 'conexion.php';
if (!empty($_POST['id'])) {
  $id = intval($_POST['id']);
  $stmt = $conn->prepare("DELETE FROM clientes WHERE id=?");
  $stmt->bind_param("i", $id);
  if ($stmt->execute()) echo "Cliente eliminado.";
  else echo "Error al eliminar.";
  $stmt->close();
}
?>
