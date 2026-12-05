<tr>
    <td><img class="miniatura" src="../imagenes/<?= $reloj['id'] ?>.jpg" alt="<?= $reloj['marca'] ?> <?= $reloj['modelo'] ?>" loading="lazy"></td>
    <td><?= $reloj['id'] ?></td>
    <td><p class="etiqueta"><?= $reloj['marca'] ?></p><?= $reloj['modelo'] ?></td>
    <td><?= $reloj['categoria'] ?></td>
    <td class="precio"><?= $reloj['precio'] ?> €</td>
    <td><?= $reloj['stock'] ?></td>
    <td>
        <details>
            <summary>Ver</summary>
            SKU: <?= $reloj['sku'] ?><br>
            Movimiento: <?= $reloj['tipo_movimiento'] ?><br>
            Caja: <?= $reloj['material_caja'] ?><br>
            Correa: <?= $reloj['material_correa'] ?><br>
            Diámetro: <?= $reloj['diametro_mm'] ?> mm<br>
            Resistencia: <?= $reloj['resistencia_agua_atm'] ?> ATM<br>
            Creado: <?= $reloj['creado_en'] ?><br>
            Actualizado: <?= $reloj['actualizado_en'] ?>
            <p><?= $reloj['descripcion'] ?></p>
        </details>
    </td>
    <td>
        <div class="acciones">
            <a class="boton secundario" href="editar_producto.php?idProducto=<?= $reloj["id"] ?>">Editar</a>
            <a class="boton" onclick="return confirm('¿Estás seguro?')" href="?idBorrar=<?= $reloj["id"] ?>">Borrar</a>
        </div>
    </td>
</tr>
