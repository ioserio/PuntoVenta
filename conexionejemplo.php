<?php
$host = '';
$bd = '';
$user = '';
$pass = '';

$conn = new mysqli($host, $user, $pass, $bd);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Establecer conjunto de caracteres para evitar problemas con tildes y eñes
if (!$conn->set_charset("utf8mb4")) {
    die("Error configurando el charset utf8mb4: " . $conn->error);
}

//echo "Conexión exitosa.";
?>





