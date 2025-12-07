<?php include 'includes/conexion.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
$query_blog = "SELECT * FROM articulos ORDER BY fecha DESC";
$resultado_blog = mysqli_query($conexion, $query_blog);
?>

<div class="contenedor">
    <div class="header-coleccion">
        <h1>Reflex Tips</h1>
        <p>Consejos rápidos para cuidar tu estilo.</p>
    </div>

    <div class="blog-feed">
        <?php 
        if (mysqli_num_rows($resultado_blog) > 0):
            while ($art = mysqli_fetch_assoc($resultado_blog)): 
        ?>
            <div class="tip-card vidrio">
                <div class="tip-img">
                    <img src="<?php echo htmlspecialchars($art['imagen']); ?>" 
                         alt="Imagen del tip"
                         onerror="this.style.display='none';">
                </div>
                
                <div class="tip-body">
                    <div class="tip-fecha">
                        <?php echo date("d M Y", strtotime($art['fecha'])); ?>
                    </div>
                    
                    <h3><?php echo htmlspecialchars($art['titulo']); ?></h3>
                    
                    <div class="tip-contenido">
                        <?php echo $art['contenido']; ?>
                    </div>
                </div>
            </div>
        <?php 
            endwhile; 
        else:
            echo '<p style="text-align:center; width:100%; opacity:0.6;">No hay tips publicados.</p>';
        endif;
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>