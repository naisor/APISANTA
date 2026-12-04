<?php
/** Debita saldo y deja constancia en la tabla `años` con el año elegido. */
require_once __DIR__ . '/db.php';

$data = cuerpoJson();
$usuario = texto($data, 'usuario', 50);
$usuarioId = isset($data['usuario_id']) ? (int)$data['usuario_id'] : null;
$monto = isset($data['monto']) && is_numeric($data['monto']) ? (float)$data['monto'] : null;
$anio = anioValido(isset($data['anio']) ? $data['anio'] : null);
$lugar = texto($data, 'lugar', 120);
$descripcion = texto($data, 'descripcion', 255);
$comentario = texto($data, 'comentario', 255);
if ($comentario === null || $comentario === '') $comentario = 'Hecho por mi (app servidor)';

if ($anio === null) fallar('Año no válido');
if ($usuario === null && $usuarioId === null) fallar('Falta usuario');
if ($monto === null || $monto <= 0) fallar('Monto no válido');

$conn = crearConexion();

if ($usuarioId !== null) {
    $stmt = $conn->prepare("SELECT id, saldo FROM snaisor WHERE id = ?");
    $stmt->bind_param("i", $usuarioId);
} else {
    $stmt = $conn->prepare("SELECT id, saldo FROM snaisor WHERE nombre = ?");
    $stmt->bind_param("s", $usuario);
}
$stmt->execute();
$stmt->bind_result($idEncontrado, $saldo);
if (!$stmt->fetch()) {
    $stmt->close(); $conn->close();
    fallar('Usuario no encontrado', 404);
}
$stmt->close();

if ($saldo < $monto) {
    $conn->close();
    responder(array('exito' => false, 'mensaje' => 'Saldo insuficiente'));
}

$nuevoSaldo = round($saldo - $monto, 2);

$conn->begin_transaction();
try {
    $stmt = $conn->prepare("UPDATE snaisor SET saldo = ?, anio = ? WHERE id = ?");
    $stmt->bind_param("dii", $nuevoSaldo, $anio, $idEncontrado);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("INSERT INTO `años` (usuario_id, anio, tipo, monto, saldo_anterior, saldo_nuevo, lugar, descripcion, comentario) VALUES (?, ?, 'debito', ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iidddsss", $idEncontrado, $anio, $monto, $saldo, $nuevoSaldo, $lugar, $descripcion, $comentario);
    $stmt->execute();
    $registroId = $stmt->insert_id;
    $stmt->close();

    $conn->commit();
} catch (Throwable $e) {
    $conn->rollback();
    $conn->close();
    fallar('Error al registrar: ' . $e->getMessage(), 500);
}
$conn->close();

responder(array(
    'exito' => true,
    'nuevoSaldo' => number_format($nuevoSaldo, 2, '.', ''),
    'registro_id' => $registroId
));
