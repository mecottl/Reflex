<?php include 'includes/conexion.php'; ?>

<?php include 'includes/header.php'; ?>

<div class="portada">
    <h1>El arte de reflejar</h1>
    <p>Diseño elegante que transforma la percepción de tus espacios. Minimalismo y cristal en perfecta armonía.</p> <a href="coleccion.php" class="boton-principal">Ver Colección</a>
</div>

<div class="contenedor">
    <div class="seccion" id="productos">
        <h2 class="titulo-seccion">Últimos Productos</h2>
        <div class="div-productos">
            <?php
            $query = "SELECT * FROM productos ORDER BY id DESC LIMIT 3";
            $resultado = mysqli_query($conexion, $query);

            if (mysqli_num_rows($resultado) > 0) {
                while ($producto = mysqli_fetch_assoc($resultado)) {
            ?>
                    <div class="tarjeta-producto vidrio">
                        <img src="<?php echo htmlspecialchars($producto['imagen']); ?>">
                        <div class="info-producto">
                            <div class="categoria"><?php echo htmlspecialchars($producto['categoria']); ?></div>
                            <div class="nombre-producto">

                                <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                            </div>
                            <div class="precio">$<?php echo number_format($producto['precio'], 2); ?></div>
                        </div>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>

    <div class="seccion">
        <h2 class="titulo-seccion">Videos recomendados</h2>
        <div class="video-marco vidrio">
            <iframe width="250" height="150" src="https://www.youtube.com/embed/Vz3nO-3CSKc?si=_FVPk9eZjwU6b23d" title="Espejos" allowfullscreen></iframe>
        </div>
    </div>

    <div class="seccion">
        <h2 class="titulo-seccion">Encuentranos</h2>
        <div class="mapa-marco vidrio">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d59600.48862739529!2d-89.73806038475561!3d20.991412908438363!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f5673004adca945%3A0xe5cd644b8f1d2f97!2sRM%20Espejos%20y%20Cristales!5e0!3m2!1ses-419!2smx!4v1765074520421!5m2!1ses-419!2smx" width="600" height="450" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>