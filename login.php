    <?php
    session_start();
    include("conexion.php");

    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $fila = $resultado->fetch_assoc();
        
        // Comparación directa SIN password_verify
        if ($clave === $fila['clave']) {
            $_SESSION['usuario'] = $usuario;
            header("Location: index.php");
            exit();
        } else {
            echo "❌ Clave incorrecta.";
        }
    } else {
        echo "❌ Usuario no encontrado.";
    }
    ?>

