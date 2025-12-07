<?php
include 'includes/conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $query_img = "SELECT imagen FROM productos WHERE id = $id";
    $res_img = mysqli_query($conexion, $query_img);
    
    if ($fila_img = mysqli_fetch_assoc($res_img)) {
        if (file_exists($fila_img['imagen'])) {
            unlink($fila_img['imagen']);
        }
    }
    
    $query_borrar = "DELETE FROM productos WHERE id = $id";
    
    if (mysqli_query($conexion, $query_borrar)) {
        header("Location: dashboard.php?mensaje=eliminado");
        exit();
    } else {
        echo "Error al eliminar: " . mysqli_error($conexion);
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>