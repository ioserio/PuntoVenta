<?php
require_once 'conexion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ruta = $_POST['ruta'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $distrito = $_POST['distrito'] ?? '';
    if ($ruta === '' || $distrito === '') {
        echo '❌ El campo Ruta y el Distrito son obligatorios.';
        exit;
    }
    $sql = "INSERT INTO rutas (ruta, descripcion, distrito) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt && $stmt->bind_param('sss', $ruta, $descripcion, $distrito) && $stmt->execute()) {
        echo '✅ Ruta creada correctamente.';
    } else {
        $error = $conn->error;
        echo '❌ Error al crear la ruta. ' . $error;
    }
}
?>
