<?php include 'includes/conexion.php'; ?>
<?php include 'includes/header.php'; ?>

<div class="contenedor">
    <div class="seccion" style="max-width: 800px; margin: 0px auto 20px;">
        <div class="header-coleccion" >
            <h1>Contáctanos</h1>
            <p>¿Tienes alguna duda o proyecto especial? Estamos aquí para escucharte.</p>
        </div>
        <div class="glass-card">
            <form id="form-contacto">
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" id="nombre" class="formulario-input" placeholder="Tu nombre">
                </div>

            <form id="form-contacto">
                <div class="form-group">
                    <label>Correo</label>
                    <input type="email" id="email" class="formulario-input" placeholder="email">
                </div>

                <div class="form-group">
                    <label>Asunto</label>
                    <input type="text" id="asunto" class="formulario-input" placeholder="Cotización / Duda">
                </div>

                <div class="form-group">
                    <label>Mensaje</label>
                    <textarea id="mensaje" class="formulario-input" rows="4" placeholder="¿En qué podemos ayudarte?"></textarea>
                </div>

                <button type="submit" class="btn-mirror" style="width: 100%;">Enviar Mensaje</button>
            </form>
        </div>
    </div>

    <div class="contacto-wrapper">

        <div class="contacto-info">
            <h2 class="titulo-info">Información de Contacto</h2>

            <div class="card-contacto vidrio">
                <div class="icono-box">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                    </svg>
                </div>
                <div class="texto-contacto">
                    <h3>Email</h3>
                    <p>contacto@reflex.com</p>
                    <a href="mailto:contacto@reflex.com" class="link-accion">Enviar email</a>
                </div>
            </div>

            <div class="card-contacto vidrio">
                <div class="icono-box">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </div>
                <div class="texto-contacto">
                    <h3>Teléfono</h3>
                    <p>+52 999 876 5432</p>
                    <a href="tel:+529998765432" class="link-accion">Llamar ahora</a>
                </div>
            </div>

            <div class="redes-sociales">
                <p>Síguenos en redes:</p>
                <div class="iconos-sociales">
                    <a href="#" class="social-btn vidrio"><svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" fill="#ffffff" />
                        </svg></a>
                    <a href="#" class="social-btn vidrio"><svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C6.48 2 2 6.48 2 12c0 5.003 3.665 9.153 8.438 9.876V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.986C18.335 21.153 22 17.003 22 12c0-5.52-4.48-10-10-10z" fill="#ffffff" />
                        </svg></a>
                    <a href="#" class="social-btn vidrio"><svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" fill="#ffffff" />
                        </svg></a>
                </div>
            </div>
        </div>

        <div class="contacto-mapa-container">
            <div class="mapa-marco vidrio" style="height: 100%; min-height: 400px;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d59600.48862739529!2d-89.73806038475561!3d20.991412908438363!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f5673004adca945%3A0xe5cd644b8f1d2f97!2sRM%20Espejos%20y%20Cristales!5e0!3m2!1ses-419!2smx!4v1765074520421!5m2!1ses-419!2smx" width="600" height="450" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        $('#form-contacto').on('submit', function(e) {

            e.preventDefault();

            var nombre = $('#nombre').val().trim();
            var email = $('#email').val().trim();
            var asunto = $('#asunto').val().trim();
            var mensaje = $('#mensaje').val().trim();

            if (email === '') {
                alert('Por favor, escribe tu email.');
                return false;
            }
            if (nombre === '') {
                alert('Por favor, escribe tu nombre.');
                return false;
            }

            if (asunto === '') {
                alert('Por favor, escribenos un asunto.');
                return false;
            }

            if (mensaje === '') {
                alert('Por favor, dejanos tu mensaje.');
                return false;
            }
            alert('Mensaje enviado correctamente. Nos pondremos en contacto pronto.');

            $('#form-contacto')[0].reset();
        });
    });
</script>

<?php include 'includes/footer.php'; ?>