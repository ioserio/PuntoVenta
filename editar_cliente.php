<?php
include 'conexion.php';
$id = intval($_POST['id'] ?? 0);
$nombres = trim($_POST['nombres'] ?? '');
$documento = trim($_POST['documento'] ?? '');
$direccion = trim($_POST['direccion'] ?? '');
$distrito = trim($_POST['distrito'] ?? '');
$tipo_documento = trim($_POST['tipo_documento'] ?? '');
$ruta = trim($_POST['ruta'] ?? '');
if ($id > 0 && $nombres && $documento && $tipo_documento && $ruta) {
  $stmt = $conn->prepare("UPDATE clientes SET nombres=?, documento=?, direccion=?, distrito=?, tipo_documento=?, ruta=? WHERE id=?");
  $stmt->bind_param("ssssssi", $nombres, $documento, $direccion, $distrito, $tipo_documento, $ruta, $id);
  if ($stmt->execute()) {
    echo "Cliente actualizado.";
  } else {
    echo "Error al actualizar.";
  }
  $stmt->close();
}
?>
