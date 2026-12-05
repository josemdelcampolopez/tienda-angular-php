<?php
// Copia este archivo como conexion.php en el hosting y rellena tus datos
require "rb-mysql.php";
R::setup("mysql:host=SERVIDOR;dbname=BASE_DE_DATOS", "USUARIO", "CONTRASEÑA");
