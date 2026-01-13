<?php
require_once 'conexion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    if ($id === '') {
        echo '❌ ID es obligatorio.';
        exit;
    }
    $sql = "DELETE FROM rutas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt && $stmt->bind_param('i', $id) && $stmt->execute()) {
        echo '✅ Ruta eliminada correctamente.';
    } else {
        $error = $conn->error;
        echo '❌ Error al eliminar la ruta. ' . $error;
    }
}
