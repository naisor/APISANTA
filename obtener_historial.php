<?php
/** Historial de un dueño en un año. No devuelve el BLOB de la foto. */
require_once __DIR__ . '/db.php';

$conn = crearConexion();
$usuarioId = isset($_GET['usuario_id']) ? (int)$_GET['usuario_id'] : null;
$usuario = isset($_GET['usuario']) ? trim((string)$_GET['usuario']) : null;
$anio = isset($_GET['anio']) && $_GET['anio'] !== '' ? (int)$_GET['anio'] : null;

$base = "SELECT a.id, a.usuario_id, s.nombre, a.anio, a.fecha, a.tipo, a.monto,
                a.saldo_anterior, a.saldo_nuevo, a.lugar, a.descripcion, a.comentario,
                a.foto IS NOT NULL AS tiene_foto, a.foto_comentario
         FROM `años` a JOIN snaisor s ON s.id = a.usuario_id WHERE 1=1";

if ($usuarioId !== null && $anio !== null) {
    $stmt = $conn->prepare($base . " AND a.usuario_id = ? AND a.anio = ? ORDER BY a.fecha DESC, a.id DESC");
    $stmt->bind_param("ii", $usuarioId, $anio);
} elseif ($usuarioId !== null) {
    $stmt = $conn->prepare($base . " AND a.usuario_id = ? ORDER BY a.fecha DESC, a.id DESC");
    $stmt->bind_param("i", $usuarioId);
} elseif ($usuario !== null && $anio !== null) {
    $stmt = $conn->prepare($base . " AND s.nombre = ? AND a.anio = ? ORDER BY a.fecha DESC, a.id DESC");
    $stmt->bind_param("si", $usuario, $anio);
} elseif ($usuario !== null) {
    $stmt = $conn->prepare($base . " AND s.nombre = ? ORDER BY a.fecha DESC, a.id DESC");
    $stmt->bind_param("s", $usuario);
} else {
    $stmt = $conn->prepare($base . " ORDER BY a.fecha DESC, a.id DESC");
}

$stmt->execute();
$result = $stmt->get_result();

$registros = array();
while ($row = $result->fetch_assoc()) {
    $registros[] = array(
        'id' => (int)$row['id'],
        'usuario_id' => (int)$row['usuario_id'],
        'nombre' => $row['nombre'],
        'anio' => (int)$row['anio'],
        'fecha' => $row['fecha'],
        'tipo' => $row['tipo'],
        'monto' => (float)$row['monto'],
        'saldo_anterior' => (float)$row['saldo_anterior'],
        'saldo_nuevo' => (float)$row['saldo_nuevo'],
        'lugar' => $row['lugar'],
        'descripcion' => $row['descripcion'],
        'comentario' => $row['comentario'],
        'tiene_foto' => (bool)$row['tiene_foto'],
        'foto_comentario' => $row['foto_comentario']
    );
}
$result->free();
$stmt->close();
$conn->close();

responder($registros);
