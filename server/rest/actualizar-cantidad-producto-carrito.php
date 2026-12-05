<?php
header("Content-Type: application/json; charset=utf-8");
session_start();
$jsonInfo = json_decode(file_get_contents("php://input"), true);
$id = filter_var($jsonInfo["id"] ?? null, FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1]
]);
$cantidad = filter_var($jsonInfo["cantidad"] ?? null, FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1]
]);

if ($id === false || $id === null || $cantidad === false || $cantidad === null) {
    http_response_code(400);
    echo json_encode(["error" => "Producto o cantidad no válidos"]);
    exit;
}

require "../conexion/conexion.php";
$reloj = R::getRow("SELECT stock FROM relojes WHERE id = ?", [$id]);
if (!$reloj) {
    http_response_code(404);
    echo json_encode(["error" => "No se encontró el reloj"]);
    exit;
}
if ($cantidad > (int)$reloj["stock"]) {
    http_response_code(409);
    echo json_encode(["error" => "La cantidad supera las existencias disponibles"]);
    exit;
}

foreach ($_SESSION["carrito"] ?? [] as $indice => $elemento) {
    if (is_array($elemento) && (int)($elemento[0] ?? 0) === $id) {
        $_SESSION["carrito"][$indice][1] = $cantidad;
        echo json_encode("Cantidad actualizada");
        exit;
    }
}

http_response_code(404);
echo json_encode(["error" => "El reloj no está en la cesta"]);