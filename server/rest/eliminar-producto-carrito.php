<?php
header("Content-Type: application/json; charset=utf-8");
session_start();
$jsonInfo = json_decode(file_get_contents("php://input"), true);
$id = filter_var($jsonInfo["id"] ?? null, FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1]
]);

if ($id === false || $id === null) {
    http_response_code(400);
    echo json_encode(["error" => "Identificador de reloj no válido"]);
    exit;
}

$carrito = $_SESSION["carrito"] ?? [];
if (!is_array($carrito)) {
    $carrito = [];
}

$carritoFiltrado = array_values(array_filter(
    $carrito,
    static fn($elemento) => !is_array($elemento) || (int)($elemento[0] ?? 0) !== $id
));

if (count($carritoFiltrado) === count($carrito)) {
    http_response_code(404);
    echo json_encode(["error" => "El reloj no está en la cesta"]);
    exit;
}

$_SESSION["carrito"] = $carritoFiltrado;
echo json_encode("Producto eliminado de la cesta");