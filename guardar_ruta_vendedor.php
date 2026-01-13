<?php
// guardar_ruta_vendedor.php
include 'conexion.php';

// Recibe múltiples rutas y días
$vendedor_id = isset($_POST['vendedor_id']) ? intval($_POST['vendedor_id']) : 0;
$rutas = isset($_POST['rutas']) ? $_POST['rutas'] : [];

if ($vendedor_id > 0) {
    // Eliminar todas las rutas actuales del vendedor
    $conn->query("DELETE FROM vendedor_ruta WHERE vendedor_id = $vendedor_id");

    $errores = [];
    $exitos = 0;
    if (!empty($rutas)) {
        foreach ($rutas as $ruta_id => $info) {
            $ruta_id = intval($ruta_id);
            $dia = isset($info['dia']) ? $conn->real_escape_string($info['dia']) : '';
            if ($ruta_id > 0 && $dia) {
                $sql = "INSERT INTO vendedor_ruta (vendedor_id, ruta_id, dia) VALUES ($vendedor_id, $ruta_id, '$dia')";
                if ($conn->query($sql)) {
                    $exitos++;
                } else {
                    $errores[] = "Error al asignar ruta $ruta_id ($dia): " . $conn->error;
                }
            }
        }
    }
    if ($exitos > 0) {
        echo "$exitos ruta(s) asignada(s) correctamente.";
    }
    if (!empty($errores)) {
        echo "\n" . implode("\n", $errores);
    }
} else {
    echo 'Datos incompletos.';
}
?>
