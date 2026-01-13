<?php
// editar_camion.php
require_once 'conexion.php';

if (
    isset($_POST['id'], $_POST['codigo_camion'], $_POST['placa'], $_POST['marca'], $_POST['modelo'], $_POST['capacidad'], $_POST['estado'])
) {
    $id = intval($_POST['id']);
    $codigo_camion = trim($_POST['codigo_camion']);
    $placa = trim($_POST['placa']);
    $marca = trim($_POST['marca']);
    $modelo = trim($_POST['modelo']);
    $capacidad = trim($_POST['capacidad']);
    $estado = trim($_POST['estado']);

    $sql = "UPDATE camiones SET codigo_camion=?, placa=?, marca=?, modelo=?, capacidad=?, estado=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ssssssi', $codigo_camion, $placa, $marca, $modelo, $capacidad, $estado, $id);
        if ($stmt->execute()) {
            echo 'ok';
        } else {
            echo 'error';
        }
        $stmt->close();
    } else {
        echo 'error';
    }
} else {
    echo 'error';
}
