<?php
include 'conexion.php';

$id = $_GET['id'] ?? 0;
$res = $conn->query("SELECT precio, stock FROM productos WHERE id = $id")->fetch_assoc();

echo json_encode([
  'precio' => $res['precio'] ?? 0,
  'stock'  => $res['stock'] ?? 0
]);
