<?php
header("Content-Type: application/json; charset=utf-8");

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1]
]);

if ($id === false || $id === null) {
    http_response_code(400);
    echo json_encode(["error" => "Identificador de reloj no válido"]);
    exit;
}

require "../conexion/conexion.php";
$reloj = R::getRow("SELECT * FROM relojes WHERE id = ?", [$id]);

if (!$reloj) {
    http_response_code(404);
    echo json_encode(["error" => "No se encontró el reloj"]);
    exit;
}

echo json_encode($reloj);