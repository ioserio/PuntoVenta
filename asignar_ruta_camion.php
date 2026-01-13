<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $camion_id = isset($_POST['camion_id']) ? intval($_POST['camion_id']) : 0;
    $rutas = isset($_POST['rutas']) ? $_POST['rutas'] : [];
    
    if ($camion_id <= 0 || empty($rutas)) {
        echo '❌ Faltan datos para asignar rutas.';
        exit;
    }

    // Eliminar asignaciones previas del camión
    $conn->query("DELETE FROM camion_ruta WHERE camion_id = $camion_id");

    $stmt = $conn->prepare("INSERT INTO camion_ruta (camion_id, ruta_id, fecha, dia) VALUES (?, ?, ?, ?)");
    foreach ($rutas as $ruta_id => $info) {
        $ruta_id = intval($ruta_id);
        $dia = isset($info['dia']) ? $info['dia'] : '';
        if (!$ruta_id || !$dia) continue;
        // Convertir día a fecha próxima (ejemplo: próximo lunes)
        $dias = ['Lunes'=>1,'Martes'=>2,'Miércoles'=>3,'Jueves'=>4,'Viernes'=>5,'Sábado'=>6,'Domingo'=>7];
        $hoy = date('N');
        $target = $dias[$dia];
        $diff = ($target - $hoy + 7) % 7;
        $fecha = date('Y-m-d', strtotime("+{$diff} days"));
        $stmt->bind_param('iiss', $camion_id, $ruta_id, $fecha, $dia);
        $stmt->execute();
    }
    $stmt->close();
    echo '✅ Rutas asignadas correctamente.';
} else {
    echo '❌ Método no permitido.';
}
?>