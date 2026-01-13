<?php
include 'conexion.php';

try {
    // 1. Validaciones básicas
    if (empty($_POST['cliente_id']) || empty($_POST['fecha']) || empty($_POST['productos'])) {
        exit("❌ Faltan datos obligatorios.");
    }


    $cliente_id = intval($_POST['cliente_id']);
    $fecha = $_POST['fecha'];
    $productos = json_decode($_POST['productos'], true);
    $vendedor_id = isset($_POST['vendedor_id']) ? intval($_POST['vendedor_id']) : null;

    if (!is_array($productos) || count($productos) == 0) {
        exit("❌ No se recibieron productos válidos.");
    }

    // 2. Transacción para asegurar atomicidad
    $conn->begin_transaction();

    // 3. Calcular el total del pedido
    $total = 0;
    foreach ($productos as $prod) {
        $total += floatval($prod['total']);
    }


    // 4. Insertar el pedido principal (ahora con vendedor_id)
    $stmt = $conn->prepare("INSERT INTO pedidos (fecha, fecha_sistema, cliente_id, total, vendedor_id) VALUES (?, NOW(), ?, ?, ?)");
    $stmt->bind_param("sidi", $fecha, $cliente_id, $total, $vendedor_id);
    if (!$stmt->execute()) {
        throw new Exception("❌ Error al guardar el pedido: " . $conn->error);
    }
    $pedido_id = $conn->insert_id;
    $stmt->close();

    // 5. Insertar detalle y actualizar stock
    $stmt_det = $conn->prepare("INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio) VALUES (?, ?, ?, ?)");
    $stmt_det->bind_param("iiid", $pedido_id, $producto_id, $cantidad, $precio);

    foreach ($productos as $prod) {
        $producto_id = intval($prod['id']);
        $cantidad    = intval($prod['cantidad']);
        $precio      = floatval($prod['precio']);

        // Validar stock antes de descontar
        $res = $conn->query("SELECT stock FROM productos WHERE id = $producto_id FOR UPDATE");
        if (!$res || $res->num_rows == 0) {
            throw new Exception("❌ Producto no encontrado (ID $producto_id).");
        }
        $row = $res->fetch_assoc();
        if ($row['stock'] < $cantidad) {
            throw new Exception("❌ Stock insuficiente para el producto ID $producto_id.");
        }

        // Insertar detalle
        if (!$stmt_det->execute()) {
            throw new Exception("❌ Error al guardar detalle: " . $conn->error);
        }

        // Descontar stock
        $conn->query("UPDATE productos SET stock = stock - $cantidad WHERE id = $producto_id");
    }
    $stmt_det->close();

    $conn->commit();
    echo "✔️ Pedido registrado correctamente.";
} catch (Exception $e) {
    $conn->rollback();
    echo $e->getMessage();
}
?>


