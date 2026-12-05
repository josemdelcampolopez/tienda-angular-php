<?php
// En el hosting el logo está en la raíz del proyecto; en local, en public/
$logo = is_file(__DIR__ . "/../../logo.svg") ? "../../logo.svg" : "../../public/logo.svg";
$actual = basename($_SERVER["SCRIPT_NAME"]);
$enlaces = ["nuevo_producto.php" => "Nuevo producto", "gestionar_productos.php" => "Productos", "gestionar_pedidos.php" => "Pedidos"];
?>
<header class="admin-menu">
    <a class="marca" href="index.php" style="color:inherit;text-decoration:none"><img src="<?= $logo ?>" alt="" width="40" height="40">Diez y Diez</a>
    <nav aria-label="Administración">
        <?php foreach ($enlaces as $url => $texto): ?>
        <a href="<?= $url ?>" <?= $actual === $url ? 'aria-current="page"' : '' ?>><?= $texto ?></a>
        <?php endforeach ?>
        <a href="../../index.html">Volver a la tienda</a>
    </nav>
</header>
