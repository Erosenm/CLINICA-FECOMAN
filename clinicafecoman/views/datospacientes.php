<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registro de Datos del Paciente | Clínica FECOMAN</title>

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

    footer {
      background-color: #198754;
      color: white;
      text-align: center;
      padding: 1rem;
      margin-top: 3rem;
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

    form input, form textarea, form select {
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
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-house-door-fill me-1"></i>Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-calendar2-check me-1"></i>Mis Citas</a></li>
          <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-file-medical-fill me-1"></i>Resultados</a></li>
          <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-person-fill me-1"></i>Perfil</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="#"><i class="bi bi-box-arrow-right me-1"></i>Cerrar sesión</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- CONTENIDO PRINCIPAL -->
  <div class="container">
    <h2 class="titulo-citas">Registro General de Datos del Paciente</h2>

    <form method="post" action="#">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Campo</th>
            <th>Valor</th>
          </tr>
        </thead>
        <tbody>

          <!-- DATOS PERSONALES -->
          <tr><th colspan="2" class="text-center bg-light">Datos Personales</th></tr>
          <tr>
            <td>Nombre Completo:</td>
            <td><input type="text" name="nombre" required placeholder="Ej: Juan Pérez"></td>
          </tr>
          <tr>
            <td>Edad (años):</td>
            <td><input type="number" name="edad" required min="0" placeholder="Ej: 30"></td>
          </tr>
          <tr>
            <td>Sexo:</td>
            <td>
              <select name="sexo" required>
                <option value="">Seleccione...</option>
                <option>Masculino</option>
                <option>Femenino</option>
              </select>
            </td>
          </tr>
          <tr>
            <td>Peso (kg):</td>
            <td><input type="number" step="0.1" name="peso" required min="0" placeholder="Ej: 70.5"></td>
          </tr>
          <tr>
            <td>Altura (cm):</td>
            <td><input type="number" step="0.1" name="altura" required min="0" placeholder="Ej: 170"></td>
          </tr>

          <!-- SIGNOS VITALES -->
          <tr><th colspan="2" class="text-center bg-light">Signos Vitales</th></tr>
          <tr>
            <td>Temperatura (°C):</td>
            <td><input type="number" step="0.1" name="temperatura" placeholder="Ej: 36.5"></td>
          </tr>
          <tr>
            <td>Presión Arterial (mmHg):</td>
            <td><input type="text" name="presion" placeholder="Ej: 120/80"></td>
          </tr>
          <tr>
            <td>Frecuencia Cardíaca (lat/min):</td>
            <td><input type="number" name="fc" placeholder="Ej: 80"></td>
          </tr>
          <tr>
            <td>Frecuencia Respiratoria (resp/min):</td>
            <td><input type="number" name="fr" placeholder="Ej: 18"></td>
          </tr>
          <tr>
            <td>Saturación de O₂ (%):</td>
            <td><input type="number" step="0.1" name="spo2" placeholder="Ej: 97"></td>
          </tr>

          <!-- MOTIVO DE CONSULTA -->
          <tr><th colspan="2" class="text-center bg-light">Motivo de Consulta</th></tr>
          <tr>
            <td>Descripción del Motivo:</td>
            <td><textarea name="motivo" rows="3" placeholder="Ej: Dolor abdominal, mareo, fiebre..."></textarea></td>
          </tr>

          <!-- ANTECEDENTES -->
          <tr><th colspan="2" class="text-center bg-light">Antecedentes Médicos</th></tr>
          <tr>
            <td>Enfermedades Previas:</td>
            <td><textarea name="enfermedades" rows="2" placeholder="Ej: Hipertensión, diabetes, asma..."></textarea></td>
          </tr>
          <tr>
            <td>Medicamentos Actuales:</td>
            <td><textarea name="medicamentos" rows="2" placeholder="Ej: Paracetamol, Ibuprofeno..."></textarea></td>
          </tr>
          <tr>
            <td>Alergias:</td>
            <td><textarea name="alergias" rows="2" placeholder="Ej: Alergia a penicilina..."></textarea></td>
          </tr>

          <!-- OBSERVACIONES -->
          <tr><th colspan="2" class="text-center bg-light">Observaciones y Cuidados de Enfermería</th></tr>
          <tr>
            <td>Observaciones Generales:</td>
            <td><textarea name="observaciones" rows="3" placeholder="Ej: Paciente alerta, orientado, sin signos de dolor agudo..."></textarea></td>
          </tr>
          <tr>
            <td>Acciones Realizadas:</td>
            <td><textarea name="acciones" rows="3" placeholder="Ej: Control de signos vitales, administración de medicación, reposo indicado..."></textarea></td>
          </tr>

          <!-- BOTÓN -->
          <tr>
            <td colspan="2">
              <input type="submit" value="Registrar Datos del Paciente">
            </td>
          </tr>

        </tbody>
      </table>
    </form>
  </div>

  <!-- FOOTER -->
  <footer>
    <p class="mb-0">© 2025 Clínica FECOMAN. Todos los derechos reservados.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>