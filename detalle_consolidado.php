
<?php
// Robust error handling and always return valid JSON
ini_set('display_errors', 0);
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
header('Content-Type: application/json');

include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo json_encode(['error' => 'ID inválido']);
    exit;
}

if (!$conn) {
    echo json_encode(['error' => 'Error de conexión a la base de datos']);
    exit;
}

$sql = "SELECT c.id, c.tipo, c.serie, c.numero, c.total, c.fecha, cl.nombres as cliente
        FROM comprobantes c
        JOIN clientes cl ON c.cliente_id = cl.id
        WHERE c.consolidado_id = ?";

if (!$stmt = $conn->prepare($sql)) {
    echo json_encode(['error' => 'Error en la consulta: ' . $conn->error]);
    exit;
}

if (!$stmt->bind_param('i', $id)) {
    echo json_encode(['error' => 'Error en los parámetros: ' . $stmt->error]);
    exit;
}

if (!$stmt->execute()) {
    echo json_encode(['error' => 'Error al ejecutar la consulta: ' . $stmt->error]);
    exit;
}

$res = $stmt->get_result();
$comprobantes = [];
$total = 0;
while ($row = $res->fetch_assoc()) {
    $comprobantes[] = $row;
    $total += floatval($row['total']);
}
$stmt->close();

$cantidad = count($comprobantes);


// Permitir mostrar el modal aunque no haya comprobantes

echo json_encode([
    'comprobantes' => $comprobantes,
    'total' => $total,
    'cantidad' => $cantidad
]);
