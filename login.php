<?php
include 'includes/conexion.php';

$error = '';

if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM usuarios WHERE email = '$email' AND password = '$password'";
    $resultado = mysqli_query($conexion, $query);
    
    if (mysqli_num_rows($resultado) == 1) {
        $usuario = mysqli_fetch_assoc($resultado);
        $_SESSION['usuario_id'] = $usuario['id'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Credenciales no válidas';
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-center">
    <div class="glass-card login-card">
        
        <div class="login-header">
            <div class="icono-candado">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            </div>
            <h1>Acceso Admin</h1>
        </div>
        
        <?php if ($error): ?>
            <div class="mensaje-error" style="font-size: 0.85rem; padding: 10px;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" class="input-glass" placeholder="admin@reflex.com" required>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" class="input-glass" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn-mirror" style="width: 100%; margin-top: 10px;">
                Ingresar al Dashboard
            </button>
        </form>

        <div class="login-footer">
            <a href="index.php">← Volver a la tienda</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>