<?php
include 'conexion.php';
$id_cliente = intval($_GET['id'] ?? 0);
$rutas = [];
$res = $conn->query("SELECT id, ruta, descripcion FROM rutas");
while ($r = $res->fetch_assoc()) {
    $seleccionada = false;
    $check = $conn->query("SELECT 1 FROM ruta_cliente WHERE id_ruta = {$r['id']} AND id_cliente = $id_cliente");
    if ($check && $check->num_rows > 0) $seleccionada = true;
    $rutas[] = [
        'id' => $r['id'],
        'texto' => $r['ruta'] . ' - ' . $r['descripcion'],
        'seleccionada' => $seleccionada
    ];
}
echo json_encode(['rutas' => $rutas]);
?>
