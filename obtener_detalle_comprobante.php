<?php
// obtener_detalle_comprobante.php
include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    echo json_encode([]);
    exit;
}
$sql = "SELECT d.producto_id, p.nombre, d.cantidad, d.precio_unitario, d.subtotal
        FROM detalle_comprobante d
        LEFT JOIN productos p ON d.producto_id = p.id
        WHERE d.comprobante_id = $id";
$res = $conn->query($sql);
$detalles = [];
while ($row = $res->fetch_assoc()) {
    $detalles[] = $row;
}
echo json_encode($detalles);
