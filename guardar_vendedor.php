<?php
require_once 'conexion.php';
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$codigo = trim($_POST['codigo'] ?? '');
$nombres = trim($_POST['nombres'] ?? '');
$tipo_documento = trim($_POST['tipo_documento'] ?? 'DNI');
$documento = trim($_POST['documento'] ?? '');
$estado = trim($_POST['estado'] ?? 'activo');

if ($codigo === '' || $nombres === '' || $documento === '') {
  echo '❌ Faltan datos obligatorios.';
  exit;
}

if ($id > 0) {
  $stmt = $conn->prepare("UPDATE vendedores SET codigo=?, nombres=?, tipo_documento=?, documento=?, estado=? WHERE id=?");
  $stmt->bind_param('sssssi', $codigo, $nombres, $tipo_documento, $documento, $estado, $id);
  $stmt->execute();
  $stmt->close();
  echo '✅ Vendedor actualizado.';
} else {
  $stmt = $conn->prepare("INSERT INTO vendedores (codigo, nombres, tipo_documento, documento, estado) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param('sssss', $codigo, $nombres, $tipo_documento, $documento, $estado);
  $stmt->execute();
  $stmt->close();
  echo '✅ Vendedor creado.';
}
