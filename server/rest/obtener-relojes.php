<?php
require "../conexion/conexion.php";
echo json_encode(R::getAll("SELECT * FROM relojes ORDER BY id DESC"));