<?php
include 'conexion.php';
require_once __DIR__ . '/lib/mailer_ticket.php';



$fecha_factura = isset($_POST['fecha']) ? $_POST['fecha'] : '';
$enviar_email = isset($_POST['enviar_email']) ? (bool)$_POST['enviar_email'] : false;
$email_destino = isset($_POST['email']) ? trim($_POST['email']) : '';
$lote = isset($_POST['lote']) ? 1 : 0;
$ids = isset($_POST['pedido_id']) ? $_POST['pedido_id'] : '';
if (!$ids) {
    echo 'ID de pedido inválido.';
    exit;
}
if (!$fecha_factura) {
    echo 'Fecha de facturación requerida.';
    exit;
}

// Si es lote, procesar todos los IDs
$ids_array = $lote ? explode(',', $ids) : [$ids];
$resumen = [];
// Para recolectar errores de envío en lote
$errores_email = [];
foreach ($ids_array as $pedido_id) {
    $pedido_id = intval($pedido_id);
    if ($pedido_id <= 0) continue;


    // Obtener datos del pedido y cliente, incluyendo ruta_id real y vendedor_id
    $sql = "SELECT p.*, c.tipo_documento, c.documento, c.ruta_id, p.vendedor_id FROM pedidos p JOIN clientes c ON p.cliente_id = c.id WHERE p.id = $pedido_id";
    $res = mysqli_query($conn, $sql);
    $pedido = mysqli_fetch_assoc($res);
    if (!$pedido) {
        $resumen[] = "Pedido $pedido_id no encontrado.";
        continue;
    }

    // Determinar tipo y serie
    if ($pedido['tipo_documento'] == 'RUC') {
        $tipo = 'factura';
        $serie = 'F001';
    } else {
        $tipo = 'boleta';
        $serie = 'B001';
    }

    // Obtener correlativo
    $sql = "SELECT ultimo_numero FROM correlativos WHERE tipo = '$tipo' AND serie = '$serie'";
    $res = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($res);
    $numero = $row ? $row['ultimo_numero'] + 1 : 1;

    // Actualizar correlativo
    if ($row) {
        $sql = "UPDATE correlativos SET ultimo_numero = $numero WHERE tipo = '$tipo' AND serie = '$serie'";
    } else {
        $sql = "INSERT INTO correlativos (tipo, serie, ultimo_numero) VALUES ('$tipo', '$serie', $numero)";
    }
    mysqli_query($conn, $sql);

    // Insertar comprobante con la fecha seleccionada, la ruta_id real del cliente y el vendedor_id
    $ruta_id = isset($pedido['ruta_id']) ? $pedido['ruta_id'] : 'NULL';
    $vendedor_id = isset($pedido['vendedor_id']) ? $pedido['vendedor_id'] : 'NULL';
    $sql = "INSERT INTO comprobantes (tipo, serie, numero, pedido_id, cliente_id, total, fecha, ruta_id, vendedor_id) VALUES ('$tipo', '$serie', $numero, $pedido_id, {$pedido['cliente_id']}, {$pedido['total']}, '$fecha_factura', $ruta_id, $vendedor_id)";
    mysqli_query($conn, $sql);
    $comprobante_id = mysqli_insert_id($conn);

    // Actualizar pedido
    $sql = "UPDATE pedidos SET estado = 'facturado', comprobante_id = $comprobante_id WHERE id = $pedido_id";
    mysqli_query($conn, $sql);

    $numero_formateado = str_pad($numero, 6, '0', STR_PAD_LEFT);
    $comprobante = $serie . '-' . $numero_formateado;
    $resumen[] = "Pedido $pedido_id facturado. Comprobante: $comprobante";

    // Si es lote y se solicitó envío de email, intentar enviar para cada comprobante
    if ($lote && $enviar_email && $email_destino) {
        $r = rf_send_ticket_email($conn, $comprobante_id, $email_destino);
        if (!$r['ok']) {
            $errores_email[] = "Pedido $pedido_id: " . $r['msg'];
        }
    }
}
if ($lote) {
    // Si hubo errores de email, adjuntarlos al final del resumen
    if (!empty($errores_email)) {
        $resumen[] = "\nAvisos de envío de correo:";
        foreach ($errores_email as $e) {
            $resumen[] = " - " . $e;
        }
    }
    echo implode("\n", $resumen);
    exit;
}

// Obtener datos del pedido y cliente
// Obtener datos del pedido y cliente, incluyendo ruta_id real y vendedor_id
$sql = "SELECT p.*, c.tipo_documento, c.documento, c.ruta_id, p.vendedor_id FROM pedidos p JOIN clientes c ON p.cliente_id = c.id WHERE p.id = $pedido_id";
$res = mysqli_query($conn, $sql);
$pedido = mysqli_fetch_assoc($res);
if (!$pedido) {
    echo 'Pedido no encontrado.';
    exit;
}

// Determinar tipo y serie
if ($pedido['tipo_documento'] == 'RUC') {
    $tipo = 'factura';
    $serie = 'F001';
} else {
    $tipo = 'boleta';
    $serie = 'B001';
}

// Obtener correlativo
$sql = "SELECT ultimo_numero FROM correlativos WHERE tipo = '$tipo' AND serie = '$serie'";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);
$numero = $row ? $row['ultimo_numero'] + 1 : 1;

// Actualizar correlativo
if ($row) {
    $sql = "UPDATE correlativos SET ultimo_numero = $numero WHERE tipo = '$tipo' AND serie = '$serie'";
} else {
    $sql = "INSERT INTO correlativos (tipo, serie, ultimo_numero) VALUES ('$tipo', '$serie', $numero)";
}
mysqli_query($conn, $sql);

$ruta_id = isset($pedido['ruta_id']) ? $pedido['ruta_id'] : 'NULL';
$vendedor_id = isset($pedido['vendedor_id']) ? $pedido['vendedor_id'] : 'NULL';
$sql = "INSERT INTO comprobantes (tipo, serie, numero, pedido_id, cliente_id, total, fecha, ruta_id, vendedor_id) VALUES ('$tipo', '$serie', $numero, $pedido_id, {$pedido['cliente_id']}, {$pedido['total']}, '$fecha_factura', $ruta_id, $vendedor_id)";
mysqli_query($conn, $sql);
$comprobante_id = mysqli_insert_id($conn);

// Actualizar pedido
$sql = "UPDATE pedidos SET estado = 'facturado', comprobante_id = $comprobante_id WHERE id = $pedido_id";
mysqli_query($conn, $sql);

// Respuesta
$numero_formateado = str_pad($numero, 6, '0', STR_PAD_LEFT);
$comprobante = $serie . '-' . $numero_formateado;

// Si se solicitó, enviar ticket por correo
if ($enviar_email && $email_destino) {
    // Enviar via endpoint interno
    // Nota: también podrías integrar PHPMailer aquí directamente, pero reutilizamos el endpoint para mantener una sola implementación.
    $_POST = ['comprobante_id' => $comprobante_id, 'email' => $email_destino];
    include __DIR__ . '/enviar_ticket_correo.php';
    exit; // la respuesta será JSON de ese endpoint
}

echo "Pedido facturado correctamente. Comprobante: $comprobante";
?>
