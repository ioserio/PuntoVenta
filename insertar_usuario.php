<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $correo  = trim($_POST['correo'] ?? '');
    $clave   = trim($_POST['clave'] ?? '');

    // Validación básica
    if ($usuario === '' || $correo === '' || $clave === '') {
        echo "<p class='text-danger'>❌ Todos los campos son obligatorios.</p>";
        exit;
    }

    // Validar usuario único
    $verifica = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
    $verifica->bind_param("s", $usuario);
    $verifica->execute();
    $verifica->store_result();
    if ($verifica->num_rows > 0) {
        echo "<p class='text-warning'>⚠️ Ya existe un usuario con ese nombre.</p>";
        $verifica->close();
        exit;
    }
    $verifica->close();

    // Validar correo único
    $verificaCorreo = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $verificaCorreo->bind_param("s", $correo);
    $verificaCorreo->execute();
    $verificaCorreo->store_result();
    if ($verificaCorreo->num_rows > 0) {
        echo "<p class='text-warning'>⚠️ Ya existe un usuario con ese correo.</p>";
        $verificaCorreo->close();
        exit;
    }
    $verificaCorreo->close();

    // Insertar el usuario (sin encriptar clave)
    $stmt = $conn->prepare("INSERT INTO usuarios (usuario, correo, clave) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $usuario, $correo, $clave);
    if ($stmt->execute()) {
        echo "<p class='text-success'>✔️ Usuario registrado correctamente.</p>";
    } else {
        echo "<p class='text-danger'>❌ Error al registrar: {$conn->error}</p>";
    }
    $stmt->close();
} else {
    echo "<p class='text-danger'>❌ Método no permitido.</p>";
}
?>

