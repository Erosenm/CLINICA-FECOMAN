<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Resultados Médicos | Doctor | Clínica FECOMAN</title>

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

    .titulo-resultados {
      text-align: center;
      margin: 2rem 0 1rem 0;
      color: #198754;
      font-weight: 700;
    }

    .table-resultados {
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .table-resultados th {
      background-color: #198754;
      color: white;
      text-align: center;
    }

    .table-resultados td {
      text-align: center;
    }

    .btn-verreporte {
      background-color: #198754;
      color: white;
      border: none;
    }

    .btn-verreporte:hover {
      background-color: #157347;
      color: white;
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
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-calendar2-check me-1"></i> Mis Citas</a></li>
          <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-file-medical-fill me-1"></i> Resultados</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-people-fill me-1"></i> Pacientes</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="#"><i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- TÍTULO -->
  <div class="container">
    <h2 class="titulo-resultados">Resultados de Pacientes</h2>

    <!-- TABLA DE RESULTADOS VACÍA -->
    <div class="table-responsive">
      <table class="table table-resultados table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Paciente</th>
            <th>Tipo de Análisis</th>
            <th>Fecha</th>
            <th>Resultado</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <!-- Aquí se llenarán los resultados cuando haya datos -->
        </tbody>
      </table>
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
