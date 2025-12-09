<!DOCTYPE html>

<html lang="es"> 
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="favicon.png">
    <title>Reflex</title>
    <link rel="stylesheet" href="styles.css">
</head> 
<body>
    <div class="navegacion">
        <a href="index.php" class="logo"><img src="src/logo.png" alt="">REFLEX</a> 
        <div class="menu"> 
            <a href="coleccion.php">Colección</a> 
            <a href="blog.php">Blog</a> 
            <a href="contacto.php">Contacto</a> 
            <?php 
                if (isset($_SESSION['usuario_id'])): ?> 
                <a href="dashboard.php">Dashboard</a> 
                <a href="logout.php">Salir</a> 
                <?php else: ?> 
                    <a href="login.php">Acceder</a> 
                <?php endif; ?>
            </div> 
        </div>