<?php
require "conexion.php";

$mensaje = '';
$username = '';
$email = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? '');
    $email    = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirm  = $_POST["confirm_password"] ?? '';

    if (empty($username) || empty($email) || empty($password)) {
        $mensaje = "Todos los campos son obligatorios";
    } elseif ($password !== $confirm) {
        $mensaje = "Las contraseñas no coinciden";
    } elseif (strlen($password) < 6) {
        $mensaje = "La contraseña debe tener al menos 6 caracteres";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $default_avatar = 'img/avatar_default.png';

        $sql = "INSERT INTO usuarios (nombre, email, password, avatar) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $username, $email, $hashed, $default_avatar);

        if ($stmt->execute()) {
            $id = $conn->insert_id;
            session_start();
            $_SESSION["usuario_id"]     = $id;
            $_SESSION["usuario_nombre"] = $username;
            $_SESSION["usuario_avatar"] = $default_avatar;

            header("Location: index.php?welcome=new");
            exit();
        } else {
            if ($conn->errno === 1062) {
                $check = $conn->prepare("SELECT nombre FROM usuarios WHERE nombre = ?");
                $check->bind_param("s", $username);
                $check->execute();
                $check->store_result();
                if ($check->num_rows > 0) {
                    $mensaje = "El nombre de usuario ya está en uso";
                } else {
                    $mensaje = "El correo electrónico ya está registrado";
                }
            } else {
                $mensaje = "Error del servidor, intenta más tarde";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrarse - FXJS</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
    .card { border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.5); background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); }
    .password-toggle { position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer; color: #764ba2; font-size: 1.4rem; z-index: 10; }
    .password-container { position: relative; }
    .btn-primary { background: #764ba2; border: none; }
    .btn-primary:hover { background: #5a3780; }
  </style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-11 col-sm-8 col-md-6 col-lg-4">
      <div class="card p-5 mt-5">
        <div class="text-center mb-4">
          <h2 class="fw-bold text-primary">FXJS</h2>
          <h4 class="text-muted">Crear cuenta gratuita</h4>
        </div>

        <?php if ($mensaje): ?>
          <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
          <div class="mb-3">
            <input type="text" name="username" class="form-control form-control-lg" placeholder="Nombre de usuario" value="<?= htmlspecialchars($username) ?>" required autofocus>
          </div>
          <div class="mb-3">
            <input type="email" name="email" class="form-control form-control-lg" placeholder="Correo electrónico" value="<?= htmlspecialchars($email) ?>" required>
          </div>
          <div class="mb-3 password-container">
            <input type="password" name="password" id="pass1" class="form-control form-control-lg" placeholder="Contraseña" required minlength="6">
            <i class="bi bi-eye-slash password-toggle" data-target="pass1"></i>
          </div>
          <div class="mb-4 password-container">
            <input type="password" name="confirm_password" id="pass2" class="form-control form-control-lg" placeholder="Repetir contraseña" required minlength="6">
            <i class="bi bi-eye-slash password-toggle" data-target="pass2"></i>
          </div>
          <button type="submit" class="btn btn-primary w-100 fw-bold py-3">CREAR CUENTA</button>
        </form>

        <div class="text-center mt-4">
          <a href="index.php" class="btn btn-outline-secondary w-100">Volver al inicio</a>
          <p class="mt-3 text-muted">
            ¿Ya tienes cuenta? <a href="login.php" class="text-decoration-none fw-bold text-primary">Inicia sesión</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.querySelectorAll('.password-toggle').forEach(t => {
    t.addEventListener('click', function() {
      const target = document.getElementById(this.dataset.target);
      if (target.type === 'password') {
        target.type = 'text';
        this.classList.replace('bi-eye-slash', 'bi-eye');
      } else {
        target.type = 'password';
        this.classList.replace('bi-eye', 'bi-eye-slash');
      }
    });
  });
</script>
</body>
</html>