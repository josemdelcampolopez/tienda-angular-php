<?php
session_start();

$jsonInfo = json_decode(file_get_contents("php://input"));
$rechazar = static function (string $mensaje): void {
    echo json_encode($mensaje);
    exit;
};

if (!is_object($jsonInfo)) {
    $rechazar("Datos del pedido no válidos");
}

$campos = ["nombre_completo", "direccion", "localidad", "codigo_postal", "tipo_tarjeta", "numero_tarjeta", "caducidad_tarjeta", "cvv"];
$valores = [];
foreach ($campos as $campo) {
    if (!isset($jsonInfo->$campo) || !is_string($jsonInfo->$campo) || trim($jsonInfo->$campo) === "") {
        $rechazar("Todos los campos son obligatorios");
    }
    $valores[$campo] = trim($jsonInfo->$campo);
}

$caducidad = [];
if (!in_array($valores["tipo_tarjeta"], ["Visa", "Mastercard"], true)
    || !preg_match('/^[0-9]{5}$/', $valores["codigo_postal"])
    || !preg_match('/^[0-9]{13,19}$/', $valores["numero_tarjeta"])
    || !preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2}|[0-9]{4})$/', $valores["caducidad_tarjeta"], $caducidad)
    || !preg_match('/^[0-9]{3,4}$/', $valores["cvv"])) {
    $rechazar("Revisa el código postal y los datos de la tarjeta");
}

$anio = (int) $caducidad[2];
$anio = $anio < 100 ? 2000 + $anio : $anio;
if ($anio < (int) date("Y") || ($anio === (int) date("Y") && (int) $caducidad[1] < (int) date("n"))) {
    $rechazar("La tarjeta está caducada");
}

if (empty($_SESSION["carrito"])) {
    $rechazar("El carrito está vacío");
}

require("../conexion/conexion.php");

$pedido = R::dispense("pedidos");
foreach ($valores as $campo => $valor) {
    $pedido->$campo = $valor;
}
$id_pedido = R::store($pedido);

// Una vez registrado el pedido, registrar sus productos en producto_pedido
foreach ($_SESSION["carrito"] as $pc) {
    $producto_pedido = R::dispense("productopedido"); // Hace referencia a la tabla de la BD producto_pedido
    $producto_pedido->id_pedido = $id_pedido;
    $producto_pedido->id_producto = $pc[0];
    $producto_pedido->cantidad = $pc[1];
    R::store($producto_pedido);
}

// Vaciar carrito
$_SESSION["carrito"] = array();

echo json_encode("Pedido registrado correctamente");

