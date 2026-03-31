<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'msg' => 'Método no permitido']);
    exit;
}

$nombre  = trim($_POST['nombre']  ?? '');
$email   = trim($_POST['email']   ?? '');
$fecha   = trim($_POST['fecha']   ?? '');
$hora    = trim($_POST['hora']    ?? '');
$personas = trim($_POST['personas'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');

if (!$nombre || !$email || !$fecha || !$hora) {
    echo json_encode(['ok' => false, 'msg' => 'Completa todos los campos requeridos']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'msg' => 'Correo inválido']);
    exit;
}

if (strtotime($fecha) < strtotime('today')) {
    echo json_encode(['ok' => false, 'msg' => 'La fecha no puede ser en el pasado']);
    exit;
}

$reserva = [
    'id'       => uniqid('RES-'),
    'nombre'   => htmlspecialchars($nombre),
    'email'    => htmlspecialchars($email),
    'fecha'    => $fecha,
    'hora'     => $hora,
    'personas' => $personas,
    'mensaje'  => htmlspecialchars($mensaje),
    'creado'   => date('Y-m-d H:i:s'),
];

$archivo = __DIR__ . '/reservas/reservas.json';
$lista = file_exists($archivo) ? json_decode(file_get_contents($archivo), true) : [];
$lista[] = $reserva;
file_put_contents($archivo, json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(['ok' => true, 'msg' => '¡Reserva confirmada!', 'id' => $reserva['id']]);
