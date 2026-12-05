<?php

require_once "../conexion/conexion.php";
$pedidos = R::getAll(
    "SELECT p.*, pp.*, r.*
    FROM pedidos p
    JOIN productopedido pp
    ON pp.id_pedido = p.id
    JOIN relojes r
    ON r.id = pp.id_producto"
);