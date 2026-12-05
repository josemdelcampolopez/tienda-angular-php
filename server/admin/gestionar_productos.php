<?php

//Usar red bean para pedir los productos que hay
require "../conexion/conexion.php";

// Si he recibido como parametro un id_borrar antes de nada, borro dicho registro
if (isset($_GET["idBorrar"])) {
    //Por seguridad voy a comprobar que la id sea un número para dificultar la SQL inyection
    $idBorrar = filter_var($_GET["idBorrar"], FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1]
    ]);

    if ($idBorrar !== false) {
        R::exec(
            "delete from relojes where id = ?",
            [$_GET["idBorrar"]]
        );
        //Hay que borrar también la imagen del producto
        $ruta_imagen = "../server/imagenes/$idBorrar.jpg";
        if (is_file($ruta_imagen)) {
            unlink($ruta_imagen);
        }
    }
}


$relojes = R::getAll("SELECT * FROM relojes ORDER BY id DESC");
// listarlos en gestionar_productos_html.php
//este ultimo php usara gestionar_productos_elemento_html.php por cada producto
require "gestionar_productos_html.php";
