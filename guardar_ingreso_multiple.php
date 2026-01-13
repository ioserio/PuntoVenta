<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'conexion.php';
if (!isset($_POST['fecha'], $_POST['productos'])) exit('❌ Datos incompletos.');

$fecha      = $_POST['fecha'];
$productos  = json_decode($_POST['productos'], true);
$conn->begin_transaction();

try {
  // 1) Inserto el encabezado de ingreso
  $stmt = $conn->prepare("INSERT INTO ingresos(fecha, total) VALUES(?, 0)");
  $stmt->bind_param("s", $fecha);
  $stmt->execute();
  $ingreso_id = $stmt->insert_id;
  $stmt->close();

  $total = 0;
  // 2) Preparo INSERT para detalle (ahora incluye PRECIO) y UPDATE para stock
  $insDet = $conn->prepare("
    INSERT INTO ingreso_detalle(ingreso_id, producto_id, cantidad, precio)
    VALUES(?, ?, ?, ?)
  ");
  $updStock = $conn->prepare("
    UPDATE productos
      SET stock = stock + ?
      WHERE id = ?
  ");

  foreach ($productos as $p) {
    $pid = $p['id'];
    $cant = $p['cantidad'];
    $precio = isset($p['precio']) ? floatval($p['precio']) : 0; // <--- asegúrate de que llegue precio

    // 2a) Inserto detalle (con precio)
    $insDet->bind_param("iiid", $ingreso_id, $pid, $cant, $precio);
    $insDet->execute();

    // 2b) Actualizo stock
    $updStock->bind_param("ii", $cant, $pid);
    $updStock->execute();

    // 2c) Acumulo el total
    $total += $precio * $cant;
  }
  $insDet->close();
  $updStock->close();

  // 3) Actualizo total correcto en la tabla ingresos
  $updTot = $conn->prepare("UPDATE ingresos SET total = ? WHERE id = ?");
  $updTot->bind_param("di", $total, $ingreso_id);
  $updTot->execute();
  $updTot->close();

  $conn->commit();
  echo "✅ Ingreso registrado correctamente con ID #$ingreso_id";

} catch (Exception $e) {
  $conn->rollback();
  echo "❌ Error al registrar el ingreso: " . $e->getMessage();
}
$conn->close();


