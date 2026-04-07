<?php
$conexion = new mysqli("localhost", "root", "", "clase_2");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>