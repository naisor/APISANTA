<?php
require_once __DIR__ . '/db.php';

$conn = crearConexion();
$result = $conn->query("SELECT nombre FROM snaisor WHERE saldo >= 0 ORDER BY id");

$usuarios = array();
while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row['nombre'];
}
$conn->close();

header('Content-Type: application/json; charset=utf-8');
echo json_encode($usuarios, JSON_UNESCAPED_UNICODE);
