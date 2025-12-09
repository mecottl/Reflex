<?php
include 'includes/conexion.php';

if ($_POST) {
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];
    $nombre_imagen = $_FILES['imagen']['name']; 
    $temporal = $_FILES['imagen']['tmp_name']; 
    $carpeta = "uploads/";
    $ruta_final = $carpeta . $nombre_imagen;

    move_uploaded_file($temporal, $ruta_final);

    $sql = "INSERT INTO productos (nombre, categoria, precio, descripcion, imagen) 
            VALUES ('$nombre', '$categoria', '$precio', '$descripcion', '$ruta_final')";

    mysqli_query($conexion, $sql);
    header("Location: dashboard.php");
}
?>