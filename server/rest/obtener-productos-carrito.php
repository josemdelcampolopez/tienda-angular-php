<?php

session_start();
header("Content-Type: application/json; charset=utf-8");

// NO está mal para hacer pruebas pero hay que mandar más info
//echo json_encode($_SESSION["carrito"]);

if (!isset($_SESSION["carrito"]) || !is_array($_SESSION["carrito"])) {
    echo json_encode(array());
    exit;
}

$cantidadesPorId = [];
foreach ($_SESSION["carrito"] as $elemento) {
    if (!is_array($elemento)) {
        continue;
    }

    $id = filter_var($elemento[0] ?? null, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1]
    ]);
    $cantidad = filter_var($elemento[1] ?? null, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1]
    ]);
    if ($id !== false && $cantidad !== false) {
        $cantidadesPorId[$id] = $cantidad;
    }
}

if (!$cantidadesPorId) {
    echo json_encode([]);
    exit;
}

require "../conexion/conexion.php";
$ids = array_keys($cantidadesPorId);
$marcadores = implode(",", array_fill(0, count($ids), "?"));
$productos = R::getAll("SELECT * FROM relojes WHERE id IN ($marcadores)", $ids);
$productosPorId = [];
foreach ($productos as $producto) {
    $productosPorId[(int)$producto["id"]] = $producto;
}

$respuesta = [];
foreach ($ids as $id) {
    if (isset($productosPorId[$id])) {
        $respuesta[] = [
            "producto" => $productosPorId[$id],
            "cantidad" => $cantidadesPorId[$id]
        ];
    }
}

echo json_encode($respuesta);