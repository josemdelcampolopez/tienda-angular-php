<?php $pedido = $lineas[0]; ?>
<article class="panel pedido">
    <div class="pedido-datos">
        <div>
            <h2>Pedido #<?= $pedido["id"] ?></h2>
            <p>Nombre completo: <?= $pedido["nombre_completo"] ?></p>
            <p>Dirección: <?= $pedido["direccion"] ?></p>
            <p>Localidad: <?= $pedido["localidad"] ?? "" ?></p>
            <p>Código postal: <?= $pedido["codigo_postal"] ?? "" ?></p>
        </div>
        <div>
            <p class="etiqueta">Datos de pago</p>
            <p>Tipo de tarjeta: <?= $pedido["tipo_tarjeta"] ?></p>
            <p>Número de tarjeta: **** <?= substr($pedido["numero_tarjeta"] ?? "", -4) ?></p>
            <p>Caducidad: <?= $pedido["caducidad_tarjeta"] ?? "" ?></p>
        </div>
    </div>
    <div class="pedido-productos">
        <?php foreach ($lineas as $linea): ?>
        <div class="pedido-producto">
            <p class="etiqueta"><?= $linea["marca"] ?></p>
            <p><?= $linea["modelo"] ?></p>
            <p class="precio"><?= $linea["precio"] ?> €</p>
            <p>Cantidad: <?= $linea["cantidad"] ?></p>
        </div>
        <?php endforeach ?>
    </div>
</article>
