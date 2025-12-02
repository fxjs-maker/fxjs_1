<?php
require "conexion.php";
session_start();

$error = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT id, nombre, password, avatar, ultimo_acceso FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $user = $resultado->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            // Actualizamos último acceso
            $update = $conn->prepare("UPDATE usuarios SET ultimo_acceso = CURRENT_TIMESTAMP WHERE id = ?");
            $update->bind_param("i", $user['id']);
            $update->execute();

            // Sesión completa
            $_SESSION["usuario_id"]     = $user["id"];
            $_SESSION["usuario_nombre"] = $user["nombre"];
            $_SESSION["usuario_avatar"] = $user["avatar"] ?? 'img/avatar_default.png';

            header("Location: index.php?welcome=back");
            exit;
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "El correo no está registrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión - FXJS</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body { 
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
      min-height: 100vh; 
      display: flex; 
      align-items: center; 
      font-family: 'Segoe UI', sans-serif;
    }
    .card { 
      border-radius: 24px; 
      box-shadow: 0 20px 50px rgba(0,0,0,0.5); 
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
    }
    .password-container { position: relative; }
    .password-toggle { 
      position: absolute; top: 50%; right: 15px; transform: translateY(-50%);
      cursor: pointer; color: #764ba2; font-size: 1.4rem; z-index: 10;
    }
    .btn-primary { background: #764ba2; border: none; }
    .btn-primary:hover { background: #5a3780; }
  </style>
</head>
<body class="text-dark">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-11 col-sm-8 col-md-6 col-lg-4">
      <div class="card p-5 mt-5">
        <div class="text-center mb-4">
          <h2 class="fw-bold text-primary">FXJS</h2>
          <h4 class="text-muted">Iniciar sesión</h4>
        </div>

        <?php if ($error): ?>
          <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
          <div class="mb-3">
            <input type="email" name="email" class="form-control form-control-lg" placeholder="Correo electrónico" required autofocus>
          </div>
          <div class="mb-4 password-container">
            <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="Contraseña" required>
            <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
          </div>
          <button type="submit" class="btn btn-primary w-100 fw-bold py-3">ENTRAR</button>
        </form>

        <div class="text-center mt-4">
          <a href="index.php" class="btn btn-outline-secondary w-100">Volver al inicio</a>
          <p class="mt-3 text-muted">
            ¿No tienes cuenta? <a href="registrar.php" class="text-decoration-none fw-bold text-primary">Regístrate gratis</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('togglePassword').addEventListener('click', function() {
    const pass = document.getElementById('password');
    if (pass.type === 'password') {
      pass.type = 'text';
      this.classList.replace('bi-eye-slash', 'bi-eye');
    } else {
      pass.type = 'password';
      this.classList.replace('bi-eye', 'bi-eye-slash');
    }
  });
</script>
</body>
</html>