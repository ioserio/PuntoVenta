<?php
//ini_set('display_errors', 1);
//error_reporting(E_ALL);

include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo "✅ Producto eliminado correctamente.";
        } else {
            echo "❌ Error al ejecutar la eliminación.";
        }

        $stmt->close();
    } else {
        echo "⚠️ ID de producto inválido.";
    }

    $conn->close();
} else {
    echo "❌ Método no permitido.";
}


