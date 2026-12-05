<?php
require_once "../conexion/conexion.php";

$pedidos = R::getAll("SELECT
    p.*,
    pp.cantidad,
    r.marca,
    r.modelo,
    r.precio,
    r.stock
FROM pedidos p
JOIN productopedido pp ON pp.id_pedido = p.id
JOIN relojes r ON r.id = pp.id_producto
ORDER BY p.id DESC, r.id ASC");

require "gestionar_pedidos_html.php";
