<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel del Enfermero | Clínica FECOMAN</title>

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

    .form-section {
      display: none; /* Oculto por defecto */
      margin-top: 2rem;
    }

    .form-section.show {
      display: block;
    }

    form table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      border: 1px solid #ddd;
    }

    form th, form td {
      padding: 12px;
      text-align: left;
      border: 1px solid #ddd;
    }

    form th {
      background-color: #f4f4f4;
      font-weight: bold;
    }

    form input, form textarea {
      width: 98%;
      padding: 8px;
      box-sizing: border-box;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    form input[type="submit"] {
      background-color: #198754;
      color: white;
      border: none;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
    }

    form input[type="submit"]:hover {
      background-color: #157347;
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
  <!-- NAVBAR (ENCABEZADO) -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">Clínica FECOMAN</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-house-door-fill me-1"></i> Inicio</a></li>
          <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-clipboard-data me-1"></i> Panel Enfermero</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-people-fill me-1"></i> Ver Pacientes</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-medical-fill me-1"></i> Historial</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="#"><i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- CONTENIDO PRINCIPAL: PANEL DEL ENFERMERO -->
  <div class="container">
    <h2 class="titulo-panel">Panel del Enfermero</h2>
    <p class="text-center text-muted">Bienvenido al panel de control. Selecciona una opción para continuar.</p>

    <!-- TARJETAS DE OPCIONES -->
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <i class="bi bi-clipboard-check-fill fs-1 text-success mb-3"></i>
            <h5 class="card-title">Anotar Datos del Paciente</h5>
            <p class="card-text">Registra peso, altura, temperatura y observaciones del paciente.</p>
            <button class="btn btn-primary" onclick="toggleForm()">Acceder</button>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <i class="bi bi-people-fill fs-1 text-success mb-3"></i>
            <h5 class="card-title">Ver Lista de Pacientes</h5>
            <p class="card-text">Consulta la lista de pacientes asignados y sus datos básicos.</p>
            <a href="#" class="btn btn-primary">Ver Lista</a>  <!-- Enlace a una página futura -->
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <i class="bi bi-file-earmark-text-fill fs-1 text-success mb-3"></i>
            <h5 class="card-title">Historial de Notas</h5>
            <p class="card-text">Revisa el historial de anotaciones y observaciones previas.</p>
            <a href="#" class="btn btn-primary">Ver Historial</a>  <!-- Enlace a una página futura -->
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- FOOTER (PIE DE PÁGINA) -->
  <footer>
    <p class="mb-0">© 2025 Clínica FECOMAN. Todos los derechos reservados.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JavaScript para mostrar/ocultar el formulario -->
  <script>
    function toggleForm() {
      const formSection = document.getElementById('form-section');
      formSection.classList.toggle('show');
    }
  </script>
</body>
</html>