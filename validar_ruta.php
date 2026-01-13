<?php
include 'conexion.php';
$ruta = trim($_GET['ruta'] ?? '');
$res = $conn->prepare('SELECT id FROM rutas WHERE ruta = ?');
$res->bind_param('s', $ruta);
$res->execute();
$res->store_result();
if ($res->num_rows > 0) {
    $res->bind_result($id_ruta);
    $res->fetch();
    echo json_encode(['existe' => true, 'id_ruta' => $id_ruta, 'ruta' => $ruta]);
} else {
    echo json_encode(['existe' => false]);
}
$res->close();
$conn->close();
?>
