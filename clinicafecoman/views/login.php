<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Clínica Salud & Vida</title>
    <link rel="icon" href="public/css/style.css" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> 
      body {
      
        background-image: url('../public/imgs/fondo-loginf.jpg'); 
        background-size: cover;   /* ajusta la imagen para que cubra toda la pantalla */
        background-position: center; /* centra la imagen */
        background-repeat: no-repeat; /* evita que se repita */
        height: 100vh; /* ocupa toda la altura de la ventana */
      }

      .card {
        background-color: rgba(255, 255, 255, 0.9); /* hace la tarjeta un poco transparente para que se vea el fondo */
        border-radius: 15px;
        animation: fadeIn 1s ease-in-out;/* hace  que de un efecto visual*/
      }
      .btn-success {
        background-color: #28a745;
        border: none;
      }
      .btn-success:hover {
        background-color: #218838;
      }
      .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 5px rgba(40, 167, 69, 0.5);
      }
      .form-label {
        font-weight: bold;
      }
      a {
        color: #28a745;
      }
      a:hover {
        text-decoration: underline;
      }
            @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
  </head>
  <body>
    <!-- <img src="public/imgs/fondo-loginf.jpg" alt="Fondo de Login" class="img-fluid"> -->
    <div class="container d-flex justify-content-center align-items-center vh-100">
      <div class="card shadow-sm p-4" style="max-width: 400px; width: 100%;">
        <h3 class="text-center text-success mb-4">Iniciar Sesión</h3>
        <form>
          <div class="mb-3">
            <label for="usuario" class="form-label">Usuario</label>
            <input type="text" class="form-control" id="usuario" placeholder="Ingresa tu usuario">
          </div>
          <div class="mb-3">
            <label for="clave" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="clave" placeholder="Ingresa tu contraseña">
          </div>
          <button type="submit" class="btn btn-success w-100">Ingresar</button>
        </form>
        <p class="text-center mt-3 mb-0"><a href="#" class="text-decoration-none">¿Olvidaste tu contraseña?</a></p>
        <p class="text-center mt-3 mb-0"><a href="#" class="text-decoration-none">Crear cuenta</a></p>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>