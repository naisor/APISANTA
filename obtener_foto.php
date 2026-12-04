<?php
/** Devuelve los bytes de la foto guardada en la base de datos. */
require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) fallar('Falta id');

$conn = crearConexion();
$stmt = $conn->prepare("SELECT foto, foto_tipo FROM `años` WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) { $stmt->close(); $conn->close(); fallar('Registro no encontrado', 404); }
$stmt->bind_result($foto, $tipo);
$stmt->fetch();
$stmt->close();
$conn->close();

if ($foto === null) fallar('Ese registro no tiene foto', 404);

$tipo = $tipo ?: 'image/jpeg';
if (!preg_match('#^image/[a-zA-Z0-9.+-]+$#', $tipo)) $tipo = 'image/jpeg';

while (ob_get_level()) ob_end_clean();
header('Content-Type: ' . $tipo);
header('Content-Length: ' . strlen($foto));
header('Cache-Control: public, max-age=86400');
echo $foto;
exit;
