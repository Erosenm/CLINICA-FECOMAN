<?php 
    // Datos simulados para las especialidades
    $specialties = [
        ['name' => 'Cardiología', 'icon' => 'bi-heart-pulse', 'description' => 'Cuidado avanzado del corazón y sistema circulatorio. Diagnóstico y tratamiento integral.'],
        ['name' => 'Pediatría', 'icon' => 'bi-clipboard-heart', 'description' => 'Atención médica especializada para el crecimiento y desarrollo de niños y adolescentes.'],
        ['name' => 'Traumatología', 'icon' => 'bi-bandaid', 'description' => 'Diagnóstico y tratamiento de lesiones musculoesqueléticas, fracturas y rehabilitación.'],
        ['name' => 'Odontología', 'icon' => 'bi-calendar2-heart', 'description' => 'Salud bucodental completa, desde revisiones de rutina hasta procedimientos estéticos complejos.'],
        ['name' => 'Dermatología', 'icon' => 'bi-person-badge', 'description' => 'Prevención y tratamiento de enfermedades de la piel, pelo y uñas con tecnología de punta.'],
        ['name' => 'Medicina General', 'icon' => 'bi-thermometer-half', 'description' => 'Atención primaria y seguimiento continuo para toda la familia. Tu primer contacto con la salud.'],
    ];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Especialidades - CLINICA FECOMAN</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
    <style>
        /* Variables CSS para mantener colores y facilitar cambios */
        :root {
            --color-primary: #198754; /* Verde principal */
            --color-background-light: #f8f9fa; 
            --color-text-dark: #333; 
            --color-text-light: #fefefe; 
            --font-primary: 'Montserrat', sans-serif;
            --card-background: #ffffff; 
            --shadow-light: 0 2px 4px rgba(0,0,0,0.1);
            --shadow-medium: 0 4px 8px rgba(0,0,0,0.2);
        }

        body {
            font-family: var(--font-primary);
            color: var(--color-text-dark);
            background-color: var(--color-background-light);
            transition: all 0.5s ease;
        }

        .text-primary-color { color: var(--color-primary) !important; }

        /* Página Hero */
        .page-hero-top {
            padding: 10vh 0;
            background-color: var(--card-background);
            border-bottom: 1px solid #eee;
            text-align: center;
        }
        
        .titulo-pagina-moderna {
            font-size: clamp(2.5rem, 5vw, 4.5rem); /* Título grande y legible */
            font-weight: 900;
            color: var(--color-primary);
            line-height: 1.1;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        /* Grid de Especialidades */
        .bento-grid-specialties {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            align-items: stretch;
        }

        .specialty-card {
            display: flex;
            flex-direction: column;
            text-decoration: none;
            background-color: var(--card-background);
            border: 1px solid #e0e0e0;
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: var(--shadow-light);
        }

        .specialty-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-medium);
            border-color: var(--color-primary);
        }

        .specialty-card .card-content {
            padding: 30px;
            flex-grow: 1;
        }

        .icon-specialty {
            font-size: 3.5rem;
            color: var(--color-primary);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .specialty-card:hover .icon-specialty {
            transform: rotate(5deg) scale(1.05);
        }

        .specialty-card .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-text-dark);
            margin-bottom: 10px;
        }

        .specialty-card .card-text {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .btn-discover {
            display: inline-block;
            font-weight: 600;
            color: var(--color-primary);
            transition: transform 0.3s ease;
        }

        .specialty-card:hover .btn-discover {
            transform: translateX(5px);
        }

        /* CTA Moderna */
        .cta-modern {
            background-color: var(--color-primary);
            padding: 80px 0;
            box-shadow: 0 -10px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .titulo-moderna-cta {
            font-size: clamp(1.8rem, 4vw, 3rem);
            font-weight: 800;
            color: var(--color-text-light);
            margin-bottom: 15px;
        }

        .boton-cta-blanco {
            background-color: var(--color-text-light);
            color: var(--color-primary);
            border: 2px solid var(--color-text-light);
            font-weight: 700;
            padding: 15px 40px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .boton-cta-blanco:hover {
            background-color: transparent;
            color: var(--color-text-light);
            transform: scale(1.05);
        }

        footer {
            background-color: #198754;
            color: var(--color-text-light);
        }
    </style>
</head>

<body>
    <nav class="navbar bg-light" style="box-shadow: var(--shadow-light);">
        <div class="container">
            <a class="navbar-brand text-primary-color fw-bold" href="#"><i class="bi bi-plus-square me-1"></i> CLINICA FECOMAN</a>
            <span class="navbar-text">Especialidades</span>
        </div>
    </nav>

    <section class="page-hero-top" data-aos="fade-in">
        <div class="container text-center py-5">
            <h1 class="titulo-pagina-moderna" data-aos="fade-down">Nuestras Especialidades</h1>
            <p class="lead text-muted" data-aos="fade-up" data-aos-delay="200">
                Un equipo de expertos dedicados a brindarte la mejor atención en cada área.
            </p>
        </div>
    </section>

    <section class="container py-5" data-aos="fade-in">
        <div class="row g-4 bento-grid-specialties">
            <?php foreach ($specialties as $i => $item): ?>
                <div class="col-12" data-aos="fade-up" data-aos-delay="<?php echo 100 + ($i * 100); ?>">
                    <a href="#" class="specialty-card">
                        <div class="card-content">
                            <i class="bi <?php echo $item['icon']; ?> icon-specialty"></i>
                            <h3 class="card-title"><?php echo $item['name']; ?></h3>
                            <p class="card-text"><?php echo $item['description']; ?></p>
                            <span class="btn-discover">Descubre más <i class="bi bi-arrow-right"></i></span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="cta-modern" data-aos="zoom-in">
        <div class="container text-center text-white">
            <h2 class="titulo-moderna-cta" data-aos="fade-up">¿Necesitas una consulta inmediata?</h2>
            <p class="lead" data-aos="fade-up" data-aos-delay="200">Agenda tu cita hoy mismo con el especialista que necesitas.</p>
            <a href="#" class="btn boton-cta-blanco mt-3" data-aos="fade-up" data-aos-delay="300">
                Reservar Cita Ahora
            </a>
        </div>
    </section>

    <footer class="py-3" data-aos="fade-in">
        <p class="mb-0 text-center">© 2025 CLINICA FECOMAN. Todos los derechos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>
</body>
</html>
