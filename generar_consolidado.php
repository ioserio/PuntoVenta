<?php
// generar_consolidado.php
include 'conexion.php';
header('Content-Type: application/json');

function dia_semana($fecha) {
    $dias = ['domingo','lunes','martes','miércoles','jueves','viernes','sábado'];
    $d = date('w', strtotime($fecha));
    return $dias[$d];
}

$camiones = isset($_POST['camiones']) ? $_POST['camiones'] : [];
$fecha = isset($_POST['fecha']) ? $_POST['fecha'] : '';
if (!$camiones || !$fecha) {
    echo json_encode(['ok'=>false, 'msg'=>'Faltan datos']);
    exit;
}

$dia = dia_semana($fecha);
$generados = 0;
foreach ($camiones as $camion_id) {
    // Buscar rutas asignadas a este camión para ese día
    $rutas = $conn->query("SELECT ruta_id FROM camion_ruta WHERE camion_id=$camion_id AND dia='$dia'");
    $ids_rutas = [];
    while($r = $rutas->fetch_assoc()) $ids_rutas[] = $r['ruta_id'];
    if (!$ids_rutas) continue;
    $ids_rutas_str = implode(',', $ids_rutas);
    // Buscar comprobantes de esas rutas y fecha
    $comprobantes = $conn->query("SELECT id FROM comprobantes WHERE ruta_id IN ($ids_rutas_str) AND fecha='$fecha'");
    $ids_comprobantes = [];
    while($c = $comprobantes->fetch_assoc()) $ids_comprobantes[] = $c['id'];
    if (!$ids_comprobantes) continue; // No generar camión vacío
    $ids_comprobantes_str = implode(',', $ids_comprobantes);
    // Crear consolidado
    $conn->query("INSERT INTO consolidados (camion_id, fecha) VALUES ($camion_id, '$fecha')");
    $consolidado_id = $conn->insert_id;
    // Relacionar comprobantes
    $conn->query("UPDATE comprobantes SET consolidado_id=$consolidado_id WHERE id IN ($ids_comprobantes_str)");
    $generados++;
}
if ($generados > 0) {
    echo json_encode(['ok'=>true]);
} else {
    echo json_encode(['ok'=>false, 'msg'=>'No se generó ningún consolidado (no hay comprobantes para los camiones seleccionados).']);
}
