<?php
require_once 'conexion.php';
header('Content-Type: application/json');

$camion_id = isset($_GET['camion_id']) ? intval($_GET['camion_id']) : 0;
if ($camion_id <= 0) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT cr.ruta_id, cr.dia, r.ruta, r.descripcion, r.distrito FROM camion_ruta cr
        JOIN rutas r ON cr.ruta_id = r.id
        WHERE cr.camion_id = $camion_id";
$res = $conn->query($sql);
$rutas = [];
while ($row = $res->fetch_assoc()) {
    $rutas[] = [
        'ruta_id' => $row['ruta_id'],
        'dia' => $row['dia'],
        'nombre' => $row['ruta'] . ' - ' . $row['descripcion'] . ' (' . $row['distrito'] . ')'
    ];
}
echo json_encode($rutas);
