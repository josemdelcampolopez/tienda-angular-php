<?php

require "../conexion/conexion.php";
$nuevoProducto = R::dispense("relojes");

//Entre corchetes pongo la columna
$nuevoProducto->sku = $_POST["sku"]; // -> es como el . en java (Java=usuario.nombre / PHP=$usuario->nombre)
$nuevoProducto->marca = $_POST["marca"];
$nuevoProducto->modelo = $_POST["modelo"];
$nuevoProducto->categoria = $_POST["categoria"];
$nuevoProducto->tipo_movimiento = $_POST["tipo_movimiento"];
$nuevoProducto->material_caja = $_POST["material_caja"];
$nuevoProducto->material_correa = $_POST["material_correa"];
$nuevoProducto->diametro_mm = $_POST["diametro_mm"];
$nuevoProducto->resistencia_agua_atm = $_POST["resistencia_agua_atm"];
$nuevoProducto->precio = $_POST["precio"];
$nuevoProducto->stock = $_POST["stock"];
$nuevoProducto->descripcion = $_POST["descripcion"];

//También habría que validar datos
$id_generada = R::store($nuevoProducto);

// Vamos a guardar la imagen en la siguiente ruta:
move_uploaded_file($_FILES["portada"]["tmp_name"], "../imagenes/$id_generada.jpg");
require "registro_ok.php";
