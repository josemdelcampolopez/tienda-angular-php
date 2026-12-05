<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . "/head.php"; ?>
<title>Gestionar productos · Diez y Diez</title>
</head>
<body>
<?php include __DIR__ . "/menu.php"; ?>
<main class="pagina">
    <h1>Gestionar productos</h1>
    <div class="panel tabla-caja">
        <table>
            <thead><tr><th>Foto</th><th>ID</th><th>Reloj</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Ficha</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php foreach ($relojes as $reloj) {
                    require "gestionar_productos_elemento_html.php";
                } ?>
            </tbody>
        </table>
    </div>
</main>
<footer class="admin-pie marca">Diez y Diez</footer>
</body>
</html>
