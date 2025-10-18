<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica FECOMAN - Salud y Bienestar</title>
    <link rel="stylesheet" href="public/css/style.css">
    <!-- AOS Animation Library CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body>

    <header class="main-header">
        <div class="logo">
            <a href="#">FECOMAN</a>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="#services">Nosotros</a></li>
                <li><a href="#about">Servicios</a></li>
                <li><a href="views/layouts/especialidades.php">Especialidades</a></li>
                <li><a href="#contact">Contacto</a></li>
            </ul>
        </nav>
        <div class="header-actions">
            <a href="views/login.php" class="btn btn-secondary">Iniciar sesion</a>
            <a href="views/login.php" class="btn btn-primary">Crear cuenta</a>
        </div>
    </header>

    <main>
        <section class="hero">
            <img src="public/imgs/logo_fecoman.png" alt="Logo Clínica FECOMAN" class="hero-logo" data-aos="fade-up">
            <p class="subtitle" data-aos="fade-up" data-aos-delay="100">Innovación en Cuidado de la Salud</p>
            <h1 data-aos="fade-up" data-aos-delay="200">Clínica FECOMAN</h1>
        </section>

        <section id="services" class="content-section">
            <h2 class="section-title" data-aos="fade-up"><span>Nosotros</span></h2>
            <div class="grid-container">
                <div class="grid-item" data-aos="fade-up" data-aos-delay="100">
                    <h3>Rubro y Representación</h3>
                    <p>FECOMAN LP es una federación que agrupa y representa a las cooperativas dedicadas a la
                        explotación de oro en la región del Norte del Departamento de La Paz, Bolivia. Su rol principal
                        es gremial, defender los intereses de sus afiliados y participar en la definición de políticas
                        del sector.
                    </p>
                </div>
                <div class="grid-item" data-aos="fade-up" data-aos-delay="200">
                    <h3>Gestión de Aportes y Seguridad Social</h3>
                    <p>La federación está directamente involucrada en la gestión de los aportes de sus cooperativas. Es
                        responsable de la retención y el control del aporte a la seguridad social a corto plazo (1,8%
                        del valor de la venta del mineral), lo cual se destina al seguro médico de sus afiliados (como
                        el Seguro Médico Delegado FECOMAN LP).</p>
                </div>
                <div class="grid-item" data-aos="fade-up" data-aos-delay="300">
                    <h3>Rol en la Comercialización del Oro</h3>
                    <p>FECOMAN LP trabaja en coordinación con entidades estatales como el SENARECOM (Servicio Nacional
                        de Registro y Control de la Comercialización de Minerales y Metales) para:

                        Fiscalizar la comercialización del oro.

                        Recaudar los aportes gremiales de sus afiliados.

                        Recibir información estadística sobre la comercialización del oro en el departamento.
                    </p>
                </div>
            </div>
        </section>

        <section id="about" class="content-section" style="background-color: var(--secondary-bg-color);">
            <h2 class="section-title" data-aos="fade-up">Tecnología y <span>Cuidado</span> Humano</h2>
            <p style="text-align: center; max-width: 800px; margin: -1rem auto 3rem; color: #6c757d;"
                data-aos="fade-up">
                En Clínica FECOMAN, fusionamos la tecnología médica más avanzada con un equipo de profesionales
                apasionados por el cuidado del paciente.
            </p>
            <img src="public/imgs/integral.jpg" alt="Equipo Médico Profesional"
                style="border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);" data-aos="fade-up">
        </section>

        <section id="cta" class="cta-section" data-aos="fade-in">
            <h2>¿Listo para agendar tu cita?</h2>
            <p>Accede a nuestro portal de pacientes para gestionar tus citas de forma rápida y sencilla.</p>
            <a href="views/login.php" class="btn">Agendar Ahora</a>
        </section>

        <!-- Contact Form Section -->
        <section id="contact" class="contact-form-section">
            <h2 class="section-title" data-aos="fade-up">Ponte en <span>Contacto</span></h2>
            <p style="text-align: center; max-width: 800px; margin: -1rem auto 3rem; color: #6c757d;"
                data-aos="fade-up">¿Tienes alguna pregunta? Rellena el formulario y nuestro equipo te responderá a la
                brevedad.</p>
            <div class="form-container" data-aos="fade-up">
                <form action="#" method="POST">
                    <div class="form-group"><label for="name">Nombre Completo</label><input type="text" id="name"
                            name="name" class="form-control" required></div>
                    <div class="form-group"><label for="email">Correo Electrónico</label><input type="email" id="email"
                            name="email" class="form-control" required></div>
                    <div class="form-group"><label for="subject">Asunto</label><input type="text" id="subject"
                            name="subject" class="form-control" required></div>
                    <div class="form-group"><label for="message">Mensaje</label><textarea id="message" name="message"
                            class="form-control" required></textarea></div>
                    <button type="submit" class="btn-submit">Enviar Mensaje</button>
                </form>
            </div>
        </section>

        <!-- Map Section -->
        <section class="map-section" data-aos="fade-in">
            <!-- Reemplaza el src con el código de inserción de tu ubicación en Google Maps -->
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d380.4735416049937!2d-68.126731!3d-16.496703!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915f208845cc0ed3%3A0xb272a376f601c69b!2sSeguro%20M%C3%A9dico%20Delegado%20FECOMAN%20LP!5e0!3m2!1ses!2s!4v1700000000000!5m2!1ses!2s"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </section>
    </main>

    <footer class="main-footer">
        <div class="footer-content">
            <!-- ==== ICONOS DE REDES SOCIALES AÑADIDOS AQUÍ ==== -->

            <div class="social-icons">
                <a href="https://www.tiktok.com/@fecomanlapaz" target="_blank" rel="noopener noreferrer"
                    class="social-icon tiktok" aria-label="TikTok">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" />
                    </svg>
                </a>
                <a href="https://www.instagram.com/fecoman_lp_rl/" target="_blank" rel="noopener noreferrer"
                    class="social-icon instagram" aria-label="Instagram">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                    </svg>
                </a>
                <a href="https://www.youtube.com/channel/UCXBvYaN1aXbj52AlaVvFUBQ" target="_blank"
                    rel="noopener noreferrer" class="social-icon youtube" aria-label="YouTube"><svg viewBox="0 0 24 24">
                        <path
                            d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                    </svg></a>
                <a href="https://x.com/FECOMAN_LP_RL" target="_blank" rel="noopener noreferrer"
                    class="social-icon x-twitter" aria-label="X (Twitter)"><svg viewBox="0 0 24 24">
                        <path
                            d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z" />
                    </svg></a>
            </div>
            <ul class="footer-links">
                <li><a href="#">Política de Privacidad</a></li>
                <li><a href="#">Términos de Servicio</a></li>
                <li><a href="#services">Servicios</a></li>
                <li><a href="views/login.php">Portal de Pacientes</a></li>
            </ul>
            <p class="copyright">© <?php echo date("Y"); ?> Clínica FECOMAN. Todos los derechos reservados.</p>
            <p class="copyright creator">Diseñado y desarrollado por tu equipo de desarrollo.</p>
        </div>
    </footer>

    <!-- AOS Animation Library JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    // Initialize AOS
    AOS.init({
        duration: 1000, // animation duration in ms
        once: true, // whether animation should happen only once - while scrolling down
    });
    </script>

</body>

</html>