<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  include 'conexion.php';

  $nombre = $_POST['nombre'] ?? '';
  $precio = $_POST['precio'] ?? '';

  $sql = "INSERT INTO productos (nombre, precio) VALUES (?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sd", $nombre, $precio);

  if ($stmt->execute()) {
    echo "Producto creado correctamente.";
  } else {
    echo "Error al crear producto.";
  }

  $stmt->close();
  $conn->close();
}

