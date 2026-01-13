<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo '<pre>'; var_dump($_POST); echo '</pre>'; // Depuración
    // Recoger y limpiar datos
    $nombres   = trim($_POST['nombres'] ?? '');
    $documento = trim($_POST['documento'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $distrito  = trim($_POST['distrito'] ?? '');
    $tipo_documento = trim($_POST['tipo_documento'] ?? '');
    $ruta = trim($_POST['ruta'] ?? '');

    // Validación básica
    if ($nombres === '' || $documento === '' || $tipo_documento === '' || $ruta === '') {
        echo "<p class='text-danger'>❌ Todos los campos son obligatorios.</p>";
        exit;
    }

    // Evitar duplicados por documento
    $verifica = $conn->prepare("SELECT id FROM clientes WHERE documento = ?");
    $verifica->bind_param("s", $documento);
    $verifica->execute();
    $verifica->store_result();
    if ($verifica->num_rows > 0) {
        echo "<p class='text-warning'>⚠️ Ya existe un cliente con ese documento.</p>";
        $verifica->close();
        exit;
    }
    $verifica->close();

    // Generar código automáticamente (ejemplo: último código + 1, o 800001 si no hay)
    $res = $conn->query("SELECT MAX(codigo) AS max_codigo FROM clientes");
    $row = $res->fetch_assoc();
    $codigo = $row['max_codigo'] ? ($row['max_codigo'] + 1) : 800001;

    // Buscar el id de la ruta seleccionada
    $stmt_ruta = $conn->prepare("SELECT id FROM rutas WHERE ruta = ? LIMIT 1");
    $stmt_ruta->bind_param("s", $ruta);
    $stmt_ruta->execute();
    $stmt_ruta->bind_result($ruta_id);
    $stmt_ruta->fetch();
    $stmt_ruta->close();

    if (!$ruta_id) {
        echo "<p class='text-danger'>❌ Ruta no válida.</p>";
        exit;
    }

    // Insertar el cliente con ruta_id
    $stmt = $conn->prepare("INSERT INTO clientes (nombres, documento, direccion, distrito, tipo_documento, ruta, codigo, ruta_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssii", $nombres, $documento, $direccion, $distrito, $tipo_documento, $ruta, $codigo, $ruta_id);
    if ($stmt->execute()) {
        echo "<p class='text-success'>✔️ Cliente registrado correctamente.</p>";
    } else {
        echo "<p class='text-danger'>❌ Error al registrar: {$conn->error}</p>";
    }
    $stmt->close();
} else {
    echo "<p class='text-danger'>❌ Método no permitido.</p>";
}
?>
