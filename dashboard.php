<?php
include 'includes/conexion.php';

//  sesión
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/header.php'; ?>

<div class="contenedor">
    <div class="header-coleccion">
        <h1>Panel de Administración</h1>
    </div>

    <div class="glass-card dashboard-card">
        <h3 class="form-header">Nuevo Producto</h3>
        
        <form id="form-dashboard" action="guardar_producto.php" method="POST" enctype="multipart/form-data">
            
            <div class="form-row">
                <div class="form-group form-col">
                    <label>Nombre del Espejo</label>
                    <input type="text" id="nombre" name="nombre" class="formulario-input" placeholder="Ej: Espejo Circular LED">
                </div>

                <div class="form-group form-col">
                    <label>Categoría</label>
                    <select id="categoria" name="categoria" class="formulario-input">
                        <option value="">Selecciona</option>
                        <option value="Baño">Baño</option>
                        <option value="Comedor">Comedor</option>
                        <option value="Recamara">Recámara</option>
                        <option value="Sala">Sala</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group form-col">
                    <label>Precio ($)</label>
                    <input type="number" id="precio" step="0.01" name="precio" class="formulario-input" placeholder="0.00">
                </div>
                
                <div class="form-group form-col">
                    <label>Imagen del Producto</label>
                    <input type="file" id="imagen" name="imagen" class="formulario-input" accept="image/*">
                </div>
            </div>

            <div class="form-group">
                <label>Descripción</label>
                <textarea id="descripcion" name="descripcion" class="formulario-input" rows="4" placeholder="Detalles del producto..."></textarea>
            </div>

            <button type="submit" class="btn-mirror btn-full">Publicar Producto</button>
        </form>
    </div>

    <h2 class="titulo-seccion">Inventario Actual</h2>
    
    <div class="tabla-contenedor vidrio tabla-wrapper">
        <table class="tabla-dashboard">
            <thead>
                <tr class="tabla-head-row">
                    <th class="tabla-th">Imagen</th>
                    <th class="tabla-th">Producto</th>
                    <th class="tabla-th">Categoría</th>
                    <th class="tabla-th">Precio</th>
                    <th class="tabla-th tabla-acciones">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q_productos = "SELECT * FROM productos ORDER BY id DESC";
                $r_productos = mysqli_query($conexion, $q_productos);

                while ($p = mysqli_fetch_assoc($r_productos)):
                ?>
                <tr class="tabla-row">
                    <td class="tabla-td tabla-td-img">
                        <img src="<?php echo htmlspecialchars($p['imagen']); ?>" alt="img">
                    </td>
                    <td class="tabla-td tabla-nombre"><?php echo htmlspecialchars($p['nombre']); ?></td>
                    <td class="tabla-td tabla-categoria"><?php echo htmlspecialchars($p['categoria']); ?></td>
                    <td class="tabla-td">$<?php echo number_format($p['precio'], 2); ?></td>
                    <td class="tabla-td tabla-acciones">
                        <a href="eliminar_producto.php?id=<?php echo $p['id']; ?>" 
                           class="btn-accion-eliminar"
                           onclick="return confirm('¿Seguro que quieres borrar este espejo?')">
                           Eliminar
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    $('#form-dashboard').on('submit', function(e) {
        
        var nombre = $('#nombre');
        var categoria = $('#categoria');
        var precio = $('#precio');
        var imagen = $('#imagen');
        var descripcion = $('#descripcion');

        if (nombre.val().trim() === '') {
            alert('El nombre es obligatorio');
            nombre.focus();
            e.preventDefault();
            return false;
        }

        if (categoria.val() === '') {
            alert('Debes seleccionar una categoría');
            categoria.focus();
            e.preventDefault();
            return false;
        }

        if (precio.val() === '' || parseFloat(precio.val()) <= 0) {
            alert('Ingresa un precio válido');
            precio.focus();
            e.preventDefault();
            return false;
        }

        if (imagen.val() === '') {
            alert('Debes subir una imagen');
            imagen.focus();
            e.preventDefault();
            return false;
        }

        if (descripcion.val().trim() === '') {
            alert('La descripción es obligatoria');
            descripcion.focus();
            e.preventDefault();
            return false;
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>