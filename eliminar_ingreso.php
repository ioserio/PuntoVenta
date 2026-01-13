<?php
include 'conexion.php';
header('Content-Type: application/json');

// Habilita errores para debug
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    // Lee el JSON de la petición
    $input = json_decode(file_get_contents('php://input'), true);

    if (empty($input['id'])) {
        throw new Exception('ID faltante');
    }
    $id = (int)$input['id'];

    // Iniciar transacción
    $conn->begin_transaction();

    // 1) Obtener los productos y cantidades de este ingreso
    $detalle = $conn->query("SELECT producto_id, cantidad FROM ingreso_detalle WHERE ingreso_id = $id");
    if ($detalle->num_rows === 0) throw new Exception('Ingreso no encontrado o ya eliminado.');

    while ($prod = $detalle->fetch_assoc()) {
        $producto_id = (int)$prod['producto_id'];
        $cantidad_ingresada = (int)$prod['cantidad'];

        // 2) Calcular stock disponible de este producto
        // Stock real en tabla productos
        $resStock = $conn->query("SELECT stock FROM productos WHERE id = $producto_id");
        $rowStock = $resStock->fetch_assoc();
        $stock_actual = (int)($rowStock['stock'] ?? 0);

        // 3) ¿Hay suficiente stock para eliminar este ingreso?
        // Si el stock actual es menor que la cantidad de este ingreso, es porque parte del ingreso ya fue vendido/usado en pedidos.
        if ($stock_actual < $cantidad_ingresada) {
            // Cancela todo el proceso
            $conn->rollback();
            echo json_encode([
                'success' => false,
                'error'   => 'No se puede anular el ingreso porque parte de ese stock ya fue utilizado en pedidos. Stock actual: ' . $stock_actual . ', cantidad del ingreso: ' . $cantidad_ingresada
            ]);
            exit;
        }
    }

    // 4) Si pasa la validación, restar el stock de productos (devolver el stock)
    $detalle->data_seek(0); // Reiniciar puntero para volver a iterar
    while ($prod = $detalle->fetch_assoc()) {
        $producto_id = (int)$prod['producto_id'];
        $cantidad_ingresada = (int)$prod['cantidad'];

        // Resta el stock
        $upd = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
        $upd->bind_param("ii", $cantidad_ingresada, $producto_id);
        $upd->execute();
        $upd->close();
    }

    // 5) Borrar detalle de ingreso
    $delDet = $conn->prepare("DELETE FROM ingreso_detalle WHERE ingreso_id = ?");
    $delDet->bind_param("i", $id);
    $delDet->execute();
    $detalleAfectadas = $delDet->affected_rows;
    $delDet->close();

    // 6) Borrar encabezado de ingreso
    $delEnc = $conn->prepare("DELETE FROM ingresos WHERE id = ?");
    $delEnc->bind_param("i", $id);
    $delEnc->execute();
    $ingresoAfectadas = $delEnc->affected_rows;
    $delEnc->close();

    // Confirma la transacción
    $conn->commit();

    echo json_encode([
        'success' => true,
        'detalleAfectadas' => $detalleAfectadas,
        'ingresoAfectadas' => $ingresoAfectadas,
        'id_recibido' => $id
    ]);
} catch (Exception $e) {
    // Revertir en caso de error
    if ($conn && $conn->errno) {
        $conn->rollback();
    }
    echo json_encode([
        'success' => false,
        'error'   => $e->getMessage()
    ]);
}
$conn->close();


