<?php
/** Años disponibles para un dueño (para los spinners de las apps). */
require_once __DIR__ . '/db.php';

$conn = crearConexion();
$usuarioId = isset($_GET['usuario_id']) ? (int)$_GET['usuario_id'] : null;
$usuario = isset($_GET['usuario']) ? trim((string)$_GET['usuario']) : null;

$anios = array();
if ($usuarioId !== null) {
    $stmt = $conn->prepare("SELECT DISTINCT anio FROM `años` WHERE usuario_id = ? UNION SELECT anio FROM snaisor WHERE id = ? ORDER BY anio");
    $stmt->bind_param("ii", $usuarioId, $usuarioId);
} elseif ($usuario !== null) {
    $stmt = $conn->prepare("SELECT DISTINCT a.anio FROM `años` a JOIN snaisor s ON s.id = a.usuario_id WHERE s.nombre = ? UNION SELECT anio FROM snaisor WHERE nombre = ? ORDER BY anio");
    $stmt->bind_param("ss", $usuario, $usuario);
} else {
    $stmt = $conn->prepare("SELECT DISTINCT anio FROM `años` UNION SELECT anio FROM snaisor ORDER BY anio");
}
$stmt->execute();
$stmt->bind_result($anio);
while ($stmt->fetch()) $anios[] = (int)$anio;
$stmt->close();
$conn->close();

$actual = (int)date('Y');
// Incluir un rango amplio para que el usuario pueda elegir cualquier año,
// no solo los que ya tienen movimientos guardados.
for ($y = $actual - 10; $y <= $actual + 2; $y++) $anios[] = $y;
$anios = array_values(array_unique($anios));
sort($anios);

responder($anios);
