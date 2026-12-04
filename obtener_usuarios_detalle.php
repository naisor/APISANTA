<?php
/**
 * Devuelve id + nombre de los usuarios. Las apps cliente usan el ID para
 * consultar su dueño, así el nombre puede cambiar en la BD sin tocar la app.
 */
require_once __DIR__ . '/db.php';

$conn = crearConexion();
$result = $conn->query("SELECT id, nombre FROM snaisor ORDER BY id");

$usuarios = array();
while ($row = $result->fetch_assoc()) {
    $usuarios[] = array(
        'id' => (int)$row['id'],
        'nombre' => $row['nombre']
    );
}
$conn->close();

responder($usuarios);
