<?php
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'msg' => 'Método no permitido.']);
    exit;
}

// 1. Filtro anti-spam (honeypot): si viene lleno, ignorar silenciosamente
if (!empty($_POST['website'])) {
    echo json_encode(['ok' => true, 'msg' => 'Solicitud recibida correctamente.']);
    exit;
}

// 2. Sanitizar y validar datos
$nombre   = trim(strip_tags($_POST['nombre'] ?? ''));
$correo   = trim(filter_var($_POST['correo'] ?? '', FILTER_SANITIZE_EMAIL));
$telefono = trim(strip_tags($_POST['telefono'] ?? 'No proporcionado'));
$servicio = trim(strip_tags($_POST['servicio'] ?? ''));
$mensaje  = trim(strip_tags($_POST['mensaje'] ?? ''));

if ($nombre === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL) || $servicio === '' || $mensaje === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'msg' => 'Por favor completa todos los campos obligatorios con un correo válido.']);
    exit;
}

// 3. Configuración del correo
$destinatario = 'contacto@dev-qb.com'; // <-- Cambia por tu correo real en cPanel
$remitente    = 'no-reply@dev-qb.com'; // <-- Idealmente un correo del mismo dominio dev-qb.com
$asunto       = "=?UTF-8?B?" . base64_encode("Nueva cotización: $servicio - $nombre") . "?=";

$cuerpo = "
<html>
<head>
  <meta charset='UTF-8'>
  <style>
    body { font-family: Arial, sans-serif; color: #1e293b; line-height: 1.5; }
    .box { max-width: 600px; margin: 0 auto; border: 1px solid #cbd5e1; border-radius: 8px; overflow: hidden; }
    .header { background: #0f172a; color: #38bdf8; padding: 16px 20px; font-size: 18px; font-weight: bold; }
    .content { padding: 20px; background: #f8fafc; }
    .field { margin-bottom: 12px; }
    .label { font-weight: bold; color: #334155; }
    .msg-box { background: #ffffff; border: 1px solid #e2e8f0; padding: 12px; border-radius: 6px; margin-top: 6px; white-space: pre-line; }
  </style>
</head>
<body>
  <div class='box'>
    <div class='header'>Nueva solicitud desde dev-qb.com</div>
    <div class='content'>
      <div class='field'><span class='label'>Nombre:</span> " . htmlspecialchars($nombre) . "</div>
      <div class='field'><span class='label'>Correo:</span> " . htmlspecialchars($correo) . "</div>
      <div class='field'><span class='label'>Teléfono / WhatsApp:</span> " . htmlspecialchars($telefono) . "</div>
      <div class='field'><span class='label'>Tipo de proyecto:</span> " . htmlspecialchars($servicio) . "</div>
      <div class='field'>
        <span class='label'>Detalles del proyecto:</span>
        <div class='msg-box'>" . htmlspecialchars($mensaje) . "</div>
      </div>
    </div>
  </div>
</body>
</html>
";

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: Web dev-qb.com <{$remitente}>\r\n";
$headers .= "Reply-To: {$nombre} <{$correo}>\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// 4. Enviar correo
if (mail($destinatario, $asunto, $cuerpo, $headers)) {
    echo json_encode(['ok' => true, 'msg' => '¡Gracias! Tu solicitud fue enviada. Nos pondremos en contacto muy pronto.']);
} else {
    http_response_code(500);
    echo json_encode(['ok' => false, 'msg' => 'No se pudo enviar el correo en este momento. Escríbenos directamente a contacto@dev-qb.com.']);
}
