<?php
include 'conexion.php';
$id = intval($_POST['id'] ?? 0);
$usuario = $_POST['usuario'] ?? '';
$correo = $_POST['correo'] ?? '';
if ($id > 0 && $usuario && $correo) {
  $stmt = $conn->prepare("UPDATE usuarios SET usuario=?, correo=? WHERE id=?");
  $stmt->bind_param("ssi", $usuario, $correo, $id);
  if ($stmt->execute()) echo "Usuario actualizado.";
  else echo "Error al actualizar.";
  $stmt->close();
}
?>


