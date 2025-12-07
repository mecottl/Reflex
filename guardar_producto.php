<?php
include 'includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $categoria = mysqli_real_escape_string($conexion, $_POST['categoria']);
    $precio = $_POST['precio'];
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    
    $ruta_imagen = "";

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        
        if (!file_exists('uploads')) {
            mkdir('uploads', 0777, true);
        }

        $directorio_destino = "uploads/";
        $nombre_archivo = basename($_FILES["imagen"]["name"]);
        $extension = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));
        
        $check = getimagesize($_FILES["imagen"]["tmp_name"]);
        
        if($check !== false) {
            $nombre_unico = "espejo_" . uniqid() . "." . $extension;
            $ruta_final = $directorio_destino . $nombre_unico;

            if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_final)) {
                $ruta_imagen = $ruta_final;
                
                $sql = "INSERT INTO productos (nombre, categoria, precio, descripcion, imagen) 
                        VALUES ('$nombre', '$categoria', '$precio', '$descripcion', '$ruta_imagen')";

                if (mysqli_query($conexion, $sql)) {
                    header("Location: dashboard.php");
                    exit();
                } else {
                    echo "Error en BD: " . mysqli_error($conexion);
                }
            } else {
                echo "Error al subir archivo.";
            }
        } else {
            echo "El archivo no es una imagen.";
        }
    } else {
        echo "La imagen es obligatoria.";
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>