<?php
// enviar_ticket_correo.php
// Envia por correo el PDF de ticket de un comprobante

// Forzar respuesta JSON y capturar errores para no devolver HTML
header('Content-Type: application/json; charset=UTF-8');
ini_set('display_errors', '0');

// Logger simple
$__log_file = __DIR__ . '/log_enviar_ticket.txt';
function __log_err($msg) {
    global $__log_file;
    @file_put_contents($__log_file, '['.date('Y-m-d H:i:s')."] $msg\n", FILE_APPEND);
}

set_error_handler(function($severity, $message, $file, $line) {
    __log_err("PHP Error($severity): $message in $file:$line");
    http_response_code(500);
    echo json_encode(['ok' => false, 'msg' => 'Error del servidor']);
    exit;
});
register_shutdown_function(function() {
    $e = error_get_last();
    if ($e && in_array($e['type'] ?? 0, [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        __log_err("Fatal: {$e['message']} in {$e['file']}:{$e['line']}");
        if (!headers_sent()) header('Content-Type: application/json; charset=UTF-8');
        http_response_code(500);
        echo json_encode(['ok' => false, 'msg' => 'Error fatal del servidor']);
    }
});

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/lib/mailer_ticket.php';

$comprobante_id = isset($_POST['comprobante_id']) ? (int)$_POST['comprobante_id'] : 0;
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
if (!$comprobante_id || !$email) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Parámetros inválidos']);
    exit;
}

$res = rf_send_ticket_email($conn, $comprobante_id, $email);
if (!is_array($res)) { $res = ['ok' => false, 'msg' => 'Respuesta inválida del servidor']; }
if ($res['ok']) {
    echo json_encode(['ok' => true]);
} else {
    http_response_code(500);
    echo json_encode($res);
}
