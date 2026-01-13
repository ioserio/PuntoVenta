<?php
// obtener_rutas_vendedor.php
include 'conexion.php';

$vendedor_id = isset($_GET['vendedor_id']) ? intval($_GET['vendedor_id']) : 0;
$result = [];

if ($vendedor_id > 0) {
    $sql = "SELECT vr.id, vr.ruta_id, vr.dia, r.ruta, r.descripcion, r.distrito FROM vendedor_ruta vr
            JOIN rutas r ON vr.ruta_id = r.id
            WHERE vr.vendedor_id = $vendedor_id";
    $query = $conn->query($sql);
    while ($row = $query->fetch_assoc()) {
        $result[] = [
            'id' => $row['id'],
            'ruta_id' => $row['ruta_id'],
            'dia' => $row['dia'],
            'nombre' => $row['ruta'] . ' - ' . $row['descripcion'] . ' (' . $row['distrito'] . ')'
        ];
    }
}
header('Content-Type: application/json');
echo json_encode($result);
