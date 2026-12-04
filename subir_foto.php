<?php
/** La app cliente sube la foto que tomó y se guarda como BLOB en `años`. */
require_once __DIR__ . '/db.php';

$data = cuerpoJson();
$id = isset($data['id']) ? (int)$data['id'] : 0;
$b64 = isset($data['foto_base64']) ? (string)$data['foto_base64'] : '';
$tipo = texto($data, 'foto_tipo', 60);
$comentario = texto($data, 'comentario', 255);

if ($id <= 0) fallar('Falta id del registro');
if ($b64 === '') fallar('Falta la foto');
if (!preg_match('#^image/[a-zA-Z0-9.+-]+$#', (string)$tipo)) $tipo = 'image/jpeg';

$foto = base64_decode($b64, true);
if ($foto === false || strlen($foto) === 0) fallar('La foto no es base64 válido');
if (strlen($foto) > 12 * 1024 * 1024) fallar('La foto es demasiado grande (máx. 12 MB)');

$conn = crearConexion();
if ($comentario !== null) {
    $stmt = $conn->prepare("UPDATE `años` SET foto = ?, foto_tipo = ?, foto_comentario = ? WHERE id = ?");
    $stmt->bind_param("sssi", $foto, $tipo, $comentario, $id);
} else {
    $stmt = $conn->prepare("UPDATE `años` SET foto = ?, foto_tipo = ? WHERE id = ?");
    $stmt->bind_param("ssi", $foto, $tipo, $id);
}
$stmt->execute();
$afectadas = $stmt->affected_rows;
$stmt->close();
$conn->close();

if ($afectadas === 0) fallar('Registro no encontrado', 404);
responder(array('exito' => true, 'id' => $id));
