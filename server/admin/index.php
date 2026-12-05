<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . "/head.php"; ?>
<title>Administración · Diez y Diez</title>
</head>
<body>
<?php include __DIR__ . "/menu.php"; ?>
<main class="pagina">
    <p class="etiqueta">Panel de control</p>
    <h1>Administración</h1>
    <div class="accesos">
        <a class="panel" href="nuevo_producto.php"><h2>Nuevo producto</h2><p>Registrar un reloj con su foto.</p></a>
        <a class="panel" href="gestionar_productos.php"><h2>Productos</h2><p>Consultar, editar y borrar relojes.</p></a>
        <a class="panel" href="gestionar_pedidos.php"><h2>Pedidos</h2><p>Ver los pedidos recibidos.</p></a>
    </div>
</main>
<footer class="admin-pie marca">Diez y Diez</footer>
</body>
</html>
