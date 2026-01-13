<?php
include 'conexion.php';
// Recibir todos los campos
$codigo_camion = $_POST['codigo_camion'] ?? '';
$placa = $_POST['placa'] ?? '';
$marca = $_POST['marca'] ?? '';
$modelo = $_POST['modelo'] ?? '';
$capacidad = $_POST['capacidad'] ?? '';
$estado = $_POST['estado'] ?? 'activo';

if ($codigo_camion && $placa && $marca && $modelo && $capacidad) {
    $stmt = $conn->prepare("INSERT INTO camiones (codigo_camion, placa, marca, modelo, capacidad, estado) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('isssds', $codigo_camion, $placa, $marca, $modelo, $capacidad, $estado);
    if ($stmt->execute()) {
        echo 'ok';
    } else {
        echo 'error';
    }
} else {
    echo 'error';
}
?>
