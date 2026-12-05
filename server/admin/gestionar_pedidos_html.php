<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . "/head.php"; ?>
<title>Gestionar pedidos · Diez y Diez</title>
</head>
<body>
<?php include __DIR__ . "/menu.php"; ?>
<main class="pagina">
    <h1>Gestionar pedidos</h1>
    <?php
    // La consulta devuelve una fila por producto: se agrupan por pedido
    $agrupados = [];
    foreach ($pedidos as $fila) {
        $agrupados[$fila["id"]][] = $fila;
    }
    foreach ($agrupados as $lineas) {
        require "gestionar_pedidos_elemento_html.php";
    }
    ?>
    <?php if (empty($pedidos)): ?>
    <p>No hay pedidos registrados.</p>
    <?php endif ?>
</main>
<footer class="admin-pie marca">Diez y Diez</footer>
</body>
</html>
