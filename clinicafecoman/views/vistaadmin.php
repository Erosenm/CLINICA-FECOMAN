<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cuenta Administrativa | Clínica FECOMAN</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* =======================
       ESTILOS PERSONALIZADOS
       ======================= */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
    }

    /* Navbar */
    .navbar-brand {
      font-size: 1.3rem;
      font-weight: 600;
    }
    .nav-link {
      font-weight: 500;
      color: white !important;
      transition: color 0.3s ease;
    }
    .nav-link:hover {
      color: #ffc107 !important;
    }

    /* Bienvenida */
    .bienvenida {
      text-align: center;
      padding: 4rem 1rem;
    }
    .bienvenida h2 {
      color: #198754;
      font-weight: 700;
    }
    .bienvenida p {
      color: #6c757d;
      font-size: 1.1rem;
    }

    /* Tarjetas de opciones */
    .card-opcion {
      border-radius: 15px;
      transition: all 0.3s ease;
      padding: 2rem 1rem;
    }
    .card-opcion:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }
    .card-opcion i {
      font-size: 2.5rem;
      color: #198754;
    }
    .card-opcion h5 {
      margin-top: 1rem;
      font-weight: 600;
    }
    .card-opcion p {
      color: #6c757d;
      font-size: 0.95rem;
    }
    .card-opcion .btn-success {
      background-color: #198754;
      border: none;
      transition: background-color 0.3s ease;
    }
    .card-opcion .btn-success:hover {
      background-color: #157347;
    }

    /* Footer */
    footer {
      background-color: #198754;
      color: white;
      padding: 1rem;
      text-align: center;
      margin-top: 3rem;
    }
  </style>
</head>

<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">Clínica FECOMAN</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-house-door"></i> Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-capsule"></i> Medicamentos</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-bag"></i> Implementos Médicos</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-bar-chart-line"></i> Reportes</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="#"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- BIENVENIDA -->
  <section class="bienvenida">
    <div class="container">
      <h2>Bienvenido, <span class="text-dark">Administrativo</span></h2>
      <p>Gestiona medicamentos, implementos médicos y revisa reportes para mantener la clínica organizada.</p>
    </div>
  </section>

  <!-- PANEL PRINCIPAL -->
  <section class="container pb-5">
    <div class="row g-4">
      <!-- Tarjeta 1: Medicamentos -->
      <div class="col-md-4">
        <div class="card card-opcion text-center h-100 d-flex flex-column">
          <i class="bi bi-capsule"></i>
          <h5>Medicamentos</h5>
          <p>Agrega, actualiza o elimina medicamentos del inventario.</p>
          <a href="#" class="btn btn-success mt-auto">Gestionar Medicamentos</a>
        </div>
      </div>

      <!-- Tarjeta 2: Implementos Médicos -->
      <div class="col-md-4">
        <div class="card card-opcion text-center h-100 d-flex flex-column">
          <i class="bi bi-bag"></i>
          <h5>Implementos Médicos</h5>
          <p>Administra insumos, equipos y utensilios de la clínica.</p>
          <a href="#" class="btn btn-success mt-auto">Gestionar Implementos</a>
        </div>
      </div>

      <!-- Tarjeta 3: Reportes -->
      <div class="col-md-4">
        <div class="card card-opcion text-center h-100 d-flex flex-column">
          <i class="bi bi-bar-chart-line"></i>
          <h5>Reportes</h5>
          <p>Revisa reportes de inventario, stock y uso de medicamentos.</p>
          <a href="#" class="btn btn-success mt-auto">Ver Reportes</a>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <p class="mb-0">© 2025 Clínica FECOMAN. Todos los derechos reservados.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
