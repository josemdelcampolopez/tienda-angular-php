<?php

session_start();
session_destroy();
echo json_encode("Carrito borrado con éxito");