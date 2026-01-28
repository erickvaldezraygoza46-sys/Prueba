<?php

$conexion = mysqli_connect("localhost", "root", "", "prueba");


if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}
?>
