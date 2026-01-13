<?php
include 'conexion.php';

$pedido_id = $_POST['id'] ?? 0;

if (!$pedido_id) {
  exit("❌ ID de pedido no recibido.");
}

$conn->begin_transaction();

try {
  // Obtener productos del pedido
  $detalle = $conn->query("SELECT producto_id, cantidad FROM detalle_pedidos WHERE pedido_id = $pedido_id");

  while ($fila = $detalle->fetch_assoc()) {
    $producto_id = $fila['producto_id'];
    $cantidad = $fila['cantidad'];

    // Devolver cantidad al stock
    $conn->query("UPDATE productos SET stock = stock + $cantidad WHERE id = $producto_id");
  }

  // Eliminar detalles
  $conn->query("DELETE FROM detalle_pedidos WHERE pedido_id = $pedido_id");

  // Eliminar el pedido
  $conn->query("DELETE FROM pedidos WHERE id = $pedido_id");

  $conn->commit();
  echo "✅ Pedido eliminado y stock actualizado correctamente.";
} catch (Exception $e) {
  $conn->rollback();
  echo "❌ Error al eliminar pedido: " . $e->getMessage();
}
?>