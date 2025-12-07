<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$host = "localhost";
$usuario = "root";
$password = "";
$basedatos = "reflex";

$conexion = mysqli_connect($host, $usuario, $password, $basedatos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8");
?>
