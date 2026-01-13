
<?php
include 'conexion.php';

$pedido_id = $_POST['pedido_id'];
$cliente_id = $_POST['cliente_id'] ?? 0;
$productos = $_POST['producto_id'];
$cantidades = $_POST['cantidad'];
$precios = $_POST['precio'];

if (count($productos) == 0) {
  die("❌ Debe haber al menos un producto en el pedido.");
}


$vendedor_id = $_POST['vendedor_id'] ?? 0;
$fecha = $_POST['fecha'] ?? null;
$conn->begin_transaction();

try {
  // 1. Restaurar stock de productos del pedido anterior
  $sql = "SELECT producto_id, cantidad FROM detalle_pedidos WHERE pedido_id = $pedido_id";
  $result = $conn->query($sql);
  while ($row = $result->fetch_assoc()) {
    $pid = $row['producto_id'];
    $cant = $row['cantidad'];
    $conn->query("UPDATE productos SET stock = stock + $cant WHERE id = $pid");
  }

  // 2. Eliminar detalles anteriores
  $conn->query("DELETE FROM detalle_pedidos WHERE pedido_id = $pedido_id");

  // 3. Insertar nuevos detalles y descontar stock
  $total = 0;
  for ($i = 0; $i < count($productos); $i++) {
    $prod_id = (int) $productos[$i];
    $cant = (int) $cantidades[$i];
    $precio = (float) $precios[$i];
    $subtotal = $cant * $precio;
    $total += $subtotal;

    // Insertar detalle
    $conn->query("INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio)
                  VALUES ($pedido_id, $prod_id, $cant, $precio)");

    // Descontar stock actual
    $conn->query("UPDATE productos SET stock = stock - $cant WHERE id = $prod_id");
  }

  // 4. Actualizar total, cliente y vendedor del pedido
  $set = "total = $total";
  if ($cliente_id) $set .= ", cliente_id = $cliente_id";
  if ($vendedor_id) $set .= ", vendedor_id = $vendedor_id";
  if ($fecha) $set .= ", fecha = '" . $conn->real_escape_string($fecha) . "'";
  $conn->query("UPDATE pedidos SET $set WHERE id = $pedido_id");

  $conn->commit();
  echo "✅ Pedido actualizado correctamente.";
} catch (Exception $e) {
  $conn->rollback();
  echo "❌ Error al actualizar el pedido: " . $e->getMessage();
}
?>


