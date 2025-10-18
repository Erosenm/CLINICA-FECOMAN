<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mis Citas | Clínica FECOMAN</title>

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

    .titulo-citas {
      text-align: center;
      margin: 2rem 0 1rem 0;
      color: #198754;
      font-weight: 700;
    }

    .table-citas {
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .table-citas th {
      background-color: #198754;
      color: white;
      text-align: center;
    }
    .table-citas td {
      text-align: center;
    }

    .btn-agendar {
      background-color: #198754;
      color: white;
      border: none;
    }
    .btn-agendar:hover {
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
          <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-calendar2-check me-1"></i> Mis Citas</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-person-fill me-1"></i> Perfil</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="#"><i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- TÍTULO -->
  <div class="container">
    <h2 class="titulo-citas">Mis Citas</h2>
    <div class="text-center mb-3">
      <a href="#" class="btn btn-agendar"><i class="bi bi-plus-circle"></i> Agendar Nueva Cita</a>
    </div>

    <!-- TABLA DE CITAS VACÍA -->
    <div class="table-responsive">
      <table class="table table-citas table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Doctor</th>
            <th>Especialidad</th>
            <th>Estado</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <!-- Aquí se llenarán las citas cuando haya datos -->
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
