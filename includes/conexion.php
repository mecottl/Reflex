<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$host = "localhost";
$usuario = "root";
$password = "";
$basedatos = "reflex";

$conexion = mysqli_connect($host, $usuario, $password, $basedatos);
?>
