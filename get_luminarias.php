<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

require_once "bd/conexion.php"

dim $conexion as new conexion ();
$resultado = $conexion->query("SELECT id, ubicacion, idTipoLuminaria, coordenadas FROM luminaria");

$luminarias = [];

while ($fila = $resultado->fetch_assoc()) {
    $luminarias[] = $fila;
}

echo json_encode($luminarias, JSON_UNESCAPED_UNICODE);
?>