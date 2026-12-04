<?php
/** Conexión compartida y utilidades JSON para todos los endpoints. */
require_once __DIR__ . '/config.php';

function crearConexion() {
    global $dbConfig;
    $dbConfig = require __DIR__ . '/config.php';

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli(
        $dbConfig['host'],
        $dbConfig['user'],
        $dbConfig['password'],
        $dbConfig['dbname'],
        $dbConfig['port']
    );
    $conn->set_charset($dbConfig['charset']);
    return $conn;
}

function responder($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function fallar($mensaje, $status = 400) {
    responder(array('exito' => false, 'mensaje' => $mensaje), $status);
}

function cuerpoJson() {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : array();
}

function texto($data, $clave, $max = 255) {
    if (!isset($data[$clave])) return null;
    return mb_substr(trim((string)$data[$clave]), 0, $max);
}

function anioValido($valor) {
    if ($valor === null || $valor === '') return (int)date('Y');
    if (!is_numeric($valor)) return null;
    $anio = (int)$valor;
    return ($anio >= 2000 && $anio <= 2100) ? $anio : null;
}
