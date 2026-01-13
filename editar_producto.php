<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $precio = (float) $_POST['precio'];

    // ❌ NO ACTUALIZAR STOCK
    $sql = "UPDATE productos SET nombre = ?, precio = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdi", $nombre, $precio, $id);

    if ($stmt->execute()) {
        echo "✅ Producto actualizado correctamente.";
    } else {
        echo "❌ Error al actualizar el producto.";
    }

    $stmt->close();
    $conn->close();
}
?>



