<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CLINICA FECOMAN</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- AOS para animaciones scroll-based -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Estilos propios -->
    <link rel="stylesheet" href="public/css/style.css">
    <!-- Estilos personalizados para animaciones suaves -->
    <style>
        .fade-in {
            animation: fadeIn 1s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .hover-effect {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-effect:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }
        .btn-custom {
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .hero-title-large {
            font-size: 4rem; /* Título más grande y legible */
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <?php require_once 'app/config.php'; ?>

    <!-- Barra superior -->
    <div class="barra_superior bg-success text-white text-center py-3 d-flex justify-content-center align-items-center fade-in" data-aos="fade-down">
        <small>Cuidando tu salud con pasión y compromiso</small>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-light sombra_nav fade-in d-flex justify-content-between" data-aos="fade-in">
        <a class="navbar-brand text-success fw-bold" href="#">
            <i class="bi bi-plus-square me-1"></i> CLINICA FECOMAN
        </a>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto d-flex justify-content-end w-100">
                <li class="nav-item me-3">
                    <a class="nav-link" href="#">
                        <i class="bi bi-house-door-fill me-1"></i> Inicio
                    </a>
                </li>
                <li class="nav-item me-3">
                    <a class="nav-link" href="#quienes">
                        <i class="bi bi-people-fill me-1"></i> Nosotros
                    </a>
                </li>
                <li class="nav-item me-3">
                    <a class="nav-link" href="<?php echo BASE_URL;?>/views/login.php">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                </li>
                <li class="nav-item me-3">
                    <a class="nav-link" href="#contacto">
                        <i class="bi bi-envelope-fill me-1"></i> Contacto
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#ubicacion">
                        <i class="bi bi-geo-alt-fill me-1"></i> Ubicación
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section (Ajustada para título grande y centrado, con imagen al lado derecho) -->
    <section class="hero-section container-fluid py-5 d-flex justify-content-center align-items-center min-vh-100" data-aos="fade-in" data-aos-duration="1000">
        <div class="row w-100 align-items-center">
            <div class="col-md-6 text-center">
                <h1 class="hero-title-large text-success" data-aos="fade-up" data-aos-delay="200">Bienvenido a <br> Clínica FECOMAN</h1>
                <p class="texto_intro" data-aos="fade-up" data-aos-delay="400">Tu bienestar es nuestra misión. Atención médica con calidad y calidez humana.</p>
                <a href="<?php echo BASE_URL;?>/views/layouts/especialidades.php" class="btn boton_verde me-2 btn-custom" data-aos="fade-up" data-aos-delay="600">Especialidades</a>
                <a href="#" class="btn boton_blanco btn-custom" data-aos="fade-up" data-aos-delay="600">Conócenos</a>
            </div>
            <div class="col-md-6 text-center">
                <img src="public/imgs/FECOMAN.jfif" class="img-fluid img_bytemasters rounded shadow-sm w-75" alt="equipo" data-aos="fade-right" data-aos-delay="800">
            </div>
        </div>
    </section>

    <!-- Parte del medio -->
    <section class="container py-5" data-aos="fade-in" data-aos-duration="1000">
        <div class="row text-center justify-content-center bento-grid">
            <div class="col-md-4 mb-4">
                <div class="card borde_simple shadow-sm hover-effect" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-body">
                        <img src="public/imgs/integral.jpg" class="img-fluid rounded-circle w-100" alt="Atención Integral" data-aos="zoom-in" data-aos-delay="400">
                        <h5 class="mt-3 text-success">Atención Integral</h5>
                        <p>Consultas, emergencias y servicios especializados.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card borde_simple shadow-sm hover-effect" data-aos="fade-up" data-aos-delay="400">
                    <div class="card-body">
                        <img src="public/imgs/tecmed.jpg" class="img-fluid rounded-circle w-100" alt="Tecnología Moderna" data-aos="zoom-in" data-aos-delay="600">
                        <h5 class="mt-3 text-success">Tecnología Moderna</h5>
                        <p>Equipos médicos actualizados para tu seguridad.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card borde_simple shadow-sm hover-effect" data-aos="fade-up" data-aos-delay="600">
                    <div class="card-body">
                        <img src="public/imgs/expertos.jpg" class="img-fluid rounded-circle w-100" alt="Profesionales Expertos" data-aos="zoom-in" data-aos-delay="800">
                        <h5 class="mt-3 text-success">Profesionales Expertos</h5>
                        <p>Un equipo médico listo para atenderte con excelencia.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <hr class="linea-verde">

    <!-- Sección Quiénes Somos -->
    <section id="quienes" class="container py-5" data-aos="fade-in" data-aos-duration="1000">
        <h2 class="section-title" data-aos="fade-down">Quiénes Somos</h2>
        <div class="row align-items-center">
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <p class="lead" data-aos="slide-up">Clínica Fecoman La Paz es una clínica en Departamento de La Paz, Altiplano. Clínica Fecoman La Paz se encuentra cerca de Torre del Reloj Big Ben, así como de Plaza Uyuni.</p>
            </div>
            <div class="col-md-6 text-center" data-aos="fade-left" data-aos-delay="400">
                <img src="public/imgs/fondo-loginf.jpg" class="img-fluid rounded-4 shadow-sm w-100" alt="Clínica FECOMAN" data-aos="zoom-in">
            </div>
        </div>
    </section>

    <!-- Sección Contacto -->
    <section id="contacto" class="py-5 bg-light" data-aos="fade-in" data-aos-duration="1000">
        <div class="container">
            <h2 class="section-title">Contáctanos</h2>
            <div class="card p-4 shadow-sm">
                <form class="row g-3" novalidate>
                    <div class="col-md-6" data-aos="fade-right">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" placeholder="Tu nombre" required>
                    </div>
                    <div class="col-md-6" data-aos="fade-left">
                        <label class="form-label">Correo</label>
                        <input type="email" class="form-control" placeholder="correo@ejemplo.com" required>
                    </div>
                    <div class="col-12" data-aos="fade-up">
                        <label class="form-label">Mensaje</label>
                        <textarea class="form-control" rows="4" placeholder="Escribe tu mensaje..." required></textarea>
                    </div>
                    <div class="enviar mt-3" data-aos="fade-up">
                        <button class="btn btn-custom"><i class="bi bi-send-fill"></i> Enviar</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Sección Ubicación -->
     <section id="ubicacion" class="py-5">
    <div class="container">
        <h2 class="section-title">Dónde Estamos</h2>
        <div class="ratio ratio-16x9 shadow rounded">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d380.4735416049937!2d-68.126731!3d-16.496703!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915f208845cc0ed3%3A0xb272a376f601c69b!2sSeguro%20M%C3%A9dico%20Delegado%20FECOMAN%20LP!5e0!3m2!1ses!2s!4v1700000000000!5m2!1ses!2s"
                style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
    </section>

    <!-- Pie de página -->
    <footer class="bg-success text-white text-center py-3 fade-in" data-aos="fade-in">
        <p class="mb-0">© 2025 CLINICA FECOMAN. Todos los derechos reservados. <a href="#" class="text-white text-decoration-none">Síguenos en redes</a></p>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1200 });
        document.querySelectorAll('.hover-effect').forEach(card => {
            card.addEventListener('mouseover', () => {
                card.style.transform = 'scale(1.05)';
            });
            card.addEventListener('mouseout', () => {
                card.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>