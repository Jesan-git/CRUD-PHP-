<?php
$host       = "127.0.0.1";
$usuario    = "jesan";
$contrasena = "TuContraseña";
$nombre_bd  = "inventario";
$puerto     = 3306;

$conexion = new mysqli($host, $usuario, $contrasena, $nombre_bd, $puerto);

if ($conexion->connect_error) {
    die("se murio todo alv papu: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>