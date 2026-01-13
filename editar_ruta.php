<?php
require_once 'conexion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $ruta = $_POST['ruta'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $distrito = $_POST['distrito'] ?? '';
    if ($id === '' || $ruta === '' || $distrito === '') {
        echo '❌ ID, Ruta y Distrito son obligatorios.';
        exit;
    }
    $sql = "UPDATE rutas SET ruta = ?, descripcion = ?, distrito = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt && $stmt->bind_param('sssi', $ruta, $descripcion, $distrito, $id) && $stmt->execute()) {
        echo '✅ Ruta actualizada correctamente.';
    } else {
        $error = $conn->error;
        echo '❌ Error al actualizar la ruta. ' . $error;
    }
}
?>
