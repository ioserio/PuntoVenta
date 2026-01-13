<?php
// lib/mailer_ticket.php
// Función reutilizable para enviar por correo el ticket PDF de un comprobante

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/ticket_pdf.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Envía por correo el ticket PDF del comprobante indicado.
 *
 * @param mysqli $conn Conexión MySQLi
 * @param int $comprobante_id ID del comprobante
 * @param string $email Email de destino
 * @return array [ok => bool, msg => string]
 */
function rf_send_ticket_email(mysqli $conn, int $comprobante_id, string $email): array {
    if ($comprobante_id <= 0 || !$email) {
        return ['ok' => false, 'msg' => 'Parámetros inválidos'];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'msg' => 'Correo inválido'];
    }
    try {
        $gen = tp_generate_ticket_pdf($conn, $comprobante_id);
        if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            return ['ok' => false, 'msg' => 'PHPMailer no está instalado. Instala phpmailer/phpmailer.'];
        }
        $mail = new PHPMailer(true);
        // Configuración SMTP (Opción A: Gmail)
        // Requiere: activar 2FA en tu cuenta y crear una "Contraseña de aplicación" de Gmail.
        // Para no exponerla en el repositorio, puedes crear un archivo smtp_local.php en la raíz del proyecto con:
        // <?php return ['SMTP_PASSWORD' => 'AQUI_TU_APP_PASSWORD', 'SMTP_FROM_NAME' => 'RikFlex'];
        $localCfg = __DIR__ . '/../smtp_local.php';
        $cfg = ['SMTP_PASSWORD' => null, 'SMTP_FROM_NAME' => 'RikFlex'];
        if (is_file($localCfg)) {
            $tmp = include $localCfg;
            if (is_array($tmp)) { $cfg = array_merge($cfg, $tmp); }
        }

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'rene.merino.ci@iestpvillamaria.edu.pe';
        $mail->Password = $cfg['SMTP_PASSWORD'] ?: getenv('SMTP_PASS') ?: 'qwbk hdrv cftk cizy';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS (puerto 587)
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';
        // $mail->SMTPDebug = 0; // 2 para depurar

        $mail->setFrom('no_replyi@rikflex.com', $cfg['SMTP_FROM_NAME']);
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Ticket ' . $gen['comp']['serie'] . '-' . str_pad((string)$gen['comp']['numero'], 6, '0', STR_PAD_LEFT);
        $mail->Body = 'Adjunto encontrará su ticket en PDF.';

        $mail->addStringAttachment($gen['bytes'], $gen['filename'], 'base64', 'application/pdf');

        $mail->send();
        return ['ok' => true, 'msg' => 'Enviado'];
    } catch (Exception $e) {
        return ['ok' => false, 'msg' => $e->getMessage()];
    }
}
