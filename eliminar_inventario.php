<?php
// eliminar_inventario.php
include 'conexion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    if ($id <= 0) {
        http_response_code(400);
        echo 'ID inválido';
        exit;
    }
    $conn->begin_transaction();
    try {
        $stmt1 = $conn->prepare("DELETE FROM inventario_detalle WHERE inventario_id = ?");
        $stmt1->bind_param('i', $id);
        $stmt1->execute();
        $stmt1->close();
        $stmt2 = $conn->prepare("DELETE FROM inventarios WHERE id = ?");
        $stmt2->bind_param('i', $id);
        $stmt2->execute();
        $stmt2->close();
        $conn->commit();
        echo 'Inventario eliminado correctamente.';
    } catch (Exception $e) {
        $conn->rollback();
        http_response_code(500);
        echo 'Error al eliminar: ' . $e->getMessage();
    }
    exit;
}
echo 'Método no permitido';
