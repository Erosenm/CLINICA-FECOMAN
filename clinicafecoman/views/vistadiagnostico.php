<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel del Doctor | Clínica FECOMAN</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
    }

    .navbar-brand {
      font-weight: 600;
    }

    .nav-link {
      color: white !important;
      font-weight: 500;
    }

    .nav-link:hover {
      color: #ffc107 !important;
    }

    .titulo-panel {
      text-align: center;
      margin: 2rem 0 1rem 0;
      color: #198754;
      font-weight: 700;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card-body {
      text-align: center;
    }

    .btn-primary {
      background-color: #198754;
      border-color: #198754;
    }

    .btn-primary:hover {
      background-color: #157347;
      border-color: #157347;
    }

    .section {
      display: none;
      margin-top: 2rem;
    }

    .section.show {
      display: block;
    }

    footer {
      background-color: #198754;
      color: white;
      text-align: center;
      padding: 1rem;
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
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-house-door-fill me-1"></i> Inicio</a></li>
          <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-stethoscope me-1"></i> Panel Doctor</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-people-fill me-1"></i> Ver Pacientes</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-medical-fill me-1"></i> Historial Médico</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="#"><i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- CONTENIDO PRINCIPAL -->
  <div class="container">
    <h2 class="titulo-panel">Panel del Doctor</h2>
    <p class="text-center text-muted">Bienvenido al panel de control. Selecciona una opción para continuar.</p>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <i class="bi bi-eye-fill fs-1 text-success mb-3"></i>
            <h5 class="card-title">Ver Datos del Paciente</h5>
            <p class="card-text">Revisa los datos básicos anotados por el enfermero.</p>
            <button class="btn btn-primary">Ver Datos</button>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <i class="bi bi-clipboard-check-fill fs-1 text-success mb-3"></i>
            <h5 class="card-title">Registrar Nota Médica</h5>
            <p class="card-text">Completa la historia clínica con diagnóstico y tratamiento.</p>
            <button class="btn btn-primary">Registrar</button>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <i class="bi bi-calendar-day-fill fs-1 text-success mb-3"></i>
            <h5 class="card-title">Pacientes del Día</h5>
            <p class="card-text">Ve la lista de pacientes programados para hoy.</p>
            <button class="btn btn-primary">Ver Lista</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <p class="mb-0">© 2025 Clínica FECOMAN. Todos los derechos reservados.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>