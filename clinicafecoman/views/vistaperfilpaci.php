<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Perfil Paciente | Clínica FECOMAN</title>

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

    .titulo-perfil {
      text-align: center;
      margin: 2rem 0 1rem 0;
      color: #198754;
      font-weight: 700;
    }

    .card-perfil {
      border-radius: 12px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      padding: 2rem;
      background-color: white;
    }

    .form-control[readonly] {
      background-color: #e9ecef;
    }

    .btn-guardar {
      background-color: #198754;
      color: white;
      border: none;
    }
    .btn-guardar:hover {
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
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-medical-fill me-1"></i> Resultados</a></li>
          <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-person-fill me-1"></i> Perfil</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="#"><i class="bi bi-box-arrow-right me-1"></i> Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- PERFIL PACIENTE -->
  <div class="container">
    <h2 class="titulo-perfil">Mi Perfil</h2>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card-perfil">
          <form>
            <div class="mb-3">
              <label class="form-label">Nombre Completo</label>
              <input type="text" class="form-control" value="Aaron Alejandro Vargas Huarachi" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">Carnet de identidad</label>
              <input type="text" class="form-control" value="12345678" readonly>
            </div>
            <div class="mb-3">
              <label class="form-label">Correo Electrónico</label>
              <input type="email" class="form-control" value="aaron.vargas@correo.com">
            </div>
            <div class="mb-3">
              <label class="form-label">Teléfono</label>
              <input type="text" class="form-control" value="72123456">
            </div>
            <div class="mb-3">
              <label class="form-label">Dirección</label>
              <input type="text" class="form-control" value="Av. Principal #456">
            </div>
            <div class="mb-3">
              <label class="form-label">Fecha de Nacimiento</label>
              <input type="date" class="form-control" value="2005-10-10" readonly>
            </div>
            <div class="text-center">
              <button type="submit" class="btn btn-guardar"><i class="bi bi-save me-1"></i> Guardar Cambios</button>
            </div>
          </form>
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
