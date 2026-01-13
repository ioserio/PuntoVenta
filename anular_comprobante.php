<?php
include 'conexion.php';

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if ($id <= 0) {
    echo 'ID inválido.';
    exit;
}

// Obtener el pedido relacionado antes de anular el comprobante
$sql = "SELECT pedido_id FROM comprobantes WHERE id = $id";
$res = $conn->query($sql);
if ($res && $row = $res->fetch_assoc()) {
    $pedido_id = $row['pedido_id'];
    // Anular comprobante
    $conn->query("UPDATE comprobantes SET estado = 'anulado' WHERE id = $id");
    // Retornar pedido a pendiente
    $conn->query("UPDATE pedidos SET estado = 'pendiente' WHERE id = $pedido_id");
    echo 'Comprobante anulado y pedido retornado a pendiente.';
} else {
    echo 'No se encontró el comprobante.';
}
?>
