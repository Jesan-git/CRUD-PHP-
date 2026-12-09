<?php
$host = "127.0.0.1";
$user = "jesan";
$password = "709232";
$nombre_bd = "inventario";
$puerto = "3306";

$conexion = newsqli($host, $user, $password, $nombre_bd, $puerto);
if ($conexion->connect_error) {
    die("No hay internet papu: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>