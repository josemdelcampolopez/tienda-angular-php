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

if (!isset($_SESSION["carrito"]) || !is_array($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

$indiceExistente = null;
$cantidadActual = 0;
foreach ($_SESSION["carrito"] as $indice => $elemento) {
    if (is_array($elemento) && (int)($elemento[0] ?? 0) === $id) {
        $indiceExistente = $indice;
        $cantidadActual = (int)($elemento[1] ?? 0);
        break;
    }
}

if ($cantidadActual + $cantidad > (int)$reloj["stock"]) {
    http_response_code(409);
    echo json_encode(["error" => "La cantidad supera las existencias disponibles"]);
    exit;
}

if ($indiceExistente === null) {
    $_SESSION["carrito"][] = [$id, $cantidad];
} else {
    $_SESSION["carrito"][$indiceExistente][1] = $cantidadActual + $cantidad;
}

echo json_encode("Producto añadido a la cesta");