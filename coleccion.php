<?php include 'includes/conexion.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
$query_productos = "SELECT * FROM productos";
$query_productos .= " ORDER BY id DESC";

$resultado = mysqli_query($conexion, $query_productos);
?>

<div class="contenedor">
    
    <div class="header-coleccion">
        <h1>Nuestra Colección</h1>
        <p>Explora el catálogo completo.</p>
    </div>


    <div class="div-productos">
        <?php
        if (mysqli_num_rows($resultado) > 0) {
            while ($producto = mysqli_fetch_assoc($resultado)) {
        ?>
            <div class="tarjeta-producto vidrio">
                <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                
                <div class="info-producto">
                    <div class="categoria"><?php echo htmlspecialchars($producto['categoria']); ?></div>
                    <div class="nombre-producto">

                        <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                    </div>
                    
                    <p class="descripcion-texto">
                        <?php echo htmlspecialchars($producto['descripcion']); ?>
                    </p>
                    
                    <div class="precio">$<?php echo number_format($producto['precio'], 2); ?></div>
                </div>
            </div>
        <?php 
            }
        } 
        ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>