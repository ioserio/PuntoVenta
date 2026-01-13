<?php
// guardar_inventario.php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Soportar JSON crudo (fetch con application/json)
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    $fecha = $data['fecha'] ?? date('Y-m-d');
    $detalles = $data['detalles'] ?? [];
    // Si tienes sesión de usuario, puedes usar $_SESSION['usuario_id']
    $usuario_id = null;
    
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO inventarios (fecha, usuario_id) VALUES (?, ?)");
        $stmt->bind_param('si', $fecha, $usuario_id);
        $stmt->execute();
        $inventario_id = $stmt->insert_id;
        $stmt->close();

        $stmt_det = $conn->prepare("INSERT INTO inventario_detalle (inventario_id, producto_id, stock_real, cantidad_fisica, precio_unitario) VALUES (?, ?, ?, ?, ?)");
        foreach ($detalles as $detalle) {
            $stmt_det->bind_param('iiiid', $inventario_id, $detalle['producto_id'], $detalle['stock_real'], $detalle['cantidad_fisica'], $detalle['precio_unitario']);
            $stmt_det->execute();
        }
        $stmt_det->close();
        $conn->commit();
        echo json_encode(['success' => true, 'id' => $inventario_id]);
    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;

} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Actualizar inventario existente
    $inventario_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($inventario_id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'ID de inventario inválido']);
        exit;
    }
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    $detalles = $data['detalles'] ?? [];
    $conn->begin_transaction();
    try {
        // Opcional: actualizar cabecera (fecha, usuario, etc.) si lo deseas
        // Eliminar detalles anteriores
        $stmt_del = $conn->prepare("DELETE FROM inventario_detalle WHERE inventario_id = ?");
        $stmt_del->bind_param('i', $inventario_id);
        $stmt_del->execute();
        $stmt_del->close();

        // Insertar nuevos detalles
        $stmt_det = $conn->prepare("INSERT INTO inventario_detalle (inventario_id, producto_id, stock_real, cantidad_fisica, precio_unitario) VALUES (?, ?, ?, ?, ?)");
        foreach ($detalles as $detalle) {
            $stmt_det->bind_param('iiiid', $inventario_id, $detalle['producto_id'], $detalle['stock_real'], $detalle['cantidad_fisica'], $detalle['precio_unitario']);
            $stmt_det->execute();
        }
        $stmt_det->close();
        $conn->commit();
        echo json_encode(['success' => true, 'id' => $inventario_id]);
    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}
echo json_encode(['success' => false, 'error' => 'Método no permitido']);
