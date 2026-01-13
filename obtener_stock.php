<!---ESTE ARCHIVO ES PARA QUE EN MI FORMULARIO PEDIDO ME PIDA EL STOCK-->
<?php
include 'conexion.php';

if (!isset($_GET['id'])) {
  echo json_encode(['error' => 'ID no proporcionado']);
  exit;
}

$id = intval($_GET['id']);
$sql = "SELECT stock + IFNULL((SELECT SUM(cantidad) FROM ingreso_detalle WHERE producto_id = $id), 0) as stock_real FROM productos WHERE id = $id";
$res = $conn->query($sql);

if ($res && $row = $res->fetch_assoc()) {
  echo json_encode(['stock' => intval($row['stock_real'])]);
} else {
  echo json_encode(['error' => 'Producto no encontrado']);
}

$conn->close();
