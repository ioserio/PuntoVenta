<?php
require_once 'conexion.php';
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($id > 0) {
  $conn->query("DELETE FROM vendedores WHERE id = $id");
  echo '✅ Vendedor eliminado.';
} else {
  echo '❌ ID inválido.';
}
