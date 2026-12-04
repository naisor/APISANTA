<?php
require_once __DIR__ . '/db.php';

$conn = crearConexion();

$usuarioId = isset($_GET['usuario_id']) ? (int)$_GET['usuario_id'] : null;
$usuario = isset($_GET['usuario']) ? trim((string)$_GET['usuario']) : null;

if ($usuarioId !== null) {
    $stmt = $conn->prepare("SELECT saldo, anio FROM snaisor WHERE id = ?");
    $stmt->bind_param("i", $usuarioId);
} elseif ($usuario !== null) {
    $stmt = $conn->prepare("SELECT saldo, anio FROM snaisor WHERE nombre = ?");
    $stmt->bind_param("s", $usuario);
} else {
    fallar('Falta usuario o usuario_id');
}

$stmt->execute();
$stmt->bind_result($saldo, $anio);
if (!$stmt->fetch()) {
    $stmt->close();
    $conn->close();
    fallar('Usuario no encontrado', 404);
}
$stmt->close();
$conn->close();

responder(array(
    'saldo' => (float)$saldo,
    'anio' => (int)$anio
));
