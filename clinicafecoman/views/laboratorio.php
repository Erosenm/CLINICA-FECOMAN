<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel del Laboratorista | Clínica FECOMAN</title>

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
          <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-test-tube me-1"></i> Panel Laboratorista</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-clipboard-data me-1"></i> Ver Solicitudes</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-earmark-text me-1"></i> Historial</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="#"><i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- CONTENIDO PRINCIPAL -->
  <div class="container">
    <h2 class="titulo-panel">Panel del Laboratorista</h2>
    <p class="text-center text-muted">Selecciona una opción para continuar.</p>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <i class="bi bi-clipboard-list fs-1 text-success mb-3"></i>
            <h5 class="card-title">Ver Solicitudes de Exámenes</h5>
            <p class="card-text">Revisa las solicitudes enviadas por los médicos.</p>
            <button class="btn btn-primary" onclick="toggleSection('solicitudes-section')">Ver Solicitudes</button>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <i class="bi bi-pencil-square fs-1 text-success mb-3"></i>
            <h5 class="card-title">Registrar Resultados</h5>
            <p class="card-text">Ingresa los resultados de los exámenes realizados.</p>
            <button class="btn btn-primary" onclick="toggleSection('resultados-section')">Registrar</button>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <i class="bi bi-file-earmark-text fs-1 text-success mb-3"></i>
            <h5 class="card-title">Ver Historial de Resultados</h5>
            <p class="card-text">Consulta el historial de resultados registrados.</p>
            <button class="btn btn-primary" onclick="toggleSection('historial-section')">Ver Historial</button>
          </div>
        </div>
      </div>
    </div>

    <!-- SECCIONES OCULTAS -->
    <div id="solicitudes-section" class="section">
      <h3 class="text-center mt-4">Solicitudes de Exámenes</h3>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID Nota</th>
              <th>ID Paciente</th>
              <th>Exámenes Solicitados</th>
            </tr>
          </thead>
          <tbody>
            <!-- Los datos se cargarán desde la base de datos -->
          </tbody>
        </table>
      </div>
    </div>

    <div id="resultados-section" class="section">
      <h3 class="text-center mt-4">Registrar Resultados de Exámenes</h3>
      <form method="post" action="#">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Campo</th>
              <th>Valor</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>ID del Paciente:</td>
              <td><input type="number" name="paciente_id" required placeholder="Ej: 1"></td>
            </tr>
            <tr>
              <td>Tipo de Examen:</td>
              <td><input type="text" name="tipo_examen" required placeholder="Ej: Sangre completa"></td>
            </tr>
            <tr>
              <td>Resultados:</td>
              <td><textarea name="resultados" rows="4" required placeholder="Detalla los resultados obtenidos..."></textarea></td>
            </tr>
            <tr>
              <td>Observaciones:</td>
              <td><textarea name="observaciones" rows="3" placeholder="Observaciones adicionales..."></textarea></td>
            </tr>
            <tr>
              <td>Nombre del Laboratorista:</td>
              <td><input type="text" name="laboratorista" required placeholder="Tu nombre completo"></td>
            </tr>
            <tr>
              <td colspan="2"><input type="submit" value="Registrar Resultados"></td>
            </tr>
          </tbody>
        </table>
      </form>
    </div>

    <div id="historial-section" class="section">
      <h3 class="text-center mt-4">Historial de Resultados</h3>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Paciente</th>
              <th>Tipo de Examen</th>
              <th>Resultados</th>
              <th>Fecha</th>
            </tr>
          </thead>
          <tbody>
            <!-- Los datos se cargarán desde la base de datos -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    <p class="mb-0">© 2025 Clínica FECOMAN. Todos los derechos reservados.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JavaScript para mostrar/ocultar secciones -->
  <script>
    function toggleSection(sectionId) {
      const sections = document.querySelectorAll('.section');
      sections.forEach(section => section.classList.remove('show'));
      document.getElementById(sectionId).classList.add('show');
    }
  </script>
</body>
</html>