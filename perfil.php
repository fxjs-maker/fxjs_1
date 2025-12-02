<?php
session_start();
require "conexion.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$mensaje = '';
$error = '';


$sql = "SELECT nombre, email, avatar, biografia, sitio_web, facebook, twitter, instagram, fecha_registro, ultimo_acceso 
        FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario) {
    session_destroy();
    header("Location: login.php?error=usuario_no_encontrado");
    exit();
}

$usuario['avatar'] = $usuario['avatar'] ?: 'img/avatar_default.png';
$usuario['biografia'] = $usuario['biografia'] ?: '';
$usuario['sitio_web'] = $usuario['sitio_web'] ?: '';
$usuario['facebook'] = $usuario['facebook'] ?: '';
$usuario['twitter'] = $usuario['twitter'] ?: '';
$usuario['instagram'] = $usuario['instagram'] ?: '';

// Estadísticas reales
$stmt_fav = $conn->prepare("SELECT COUNT(*) FROM favoritos WHERE usuario_id = ?");
$stmt_fav->bind_param("i", $usuario_id);
$stmt_fav->execute();
$total_favoritos = $stmt_fav->get_result()->fetch_row()[0];

$stmt_desc = $conn->prepare("SELECT COUNT(*) FROM descargas WHERE usuario_id = ?");
$stmt_desc->bind_param("i", $usuario_id);
$stmt_desc->execute();
$total_descargas = $stmt_desc->get_result()->fetch_row()[0];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $biografia = trim($_POST['biografia'] ?? '');
    $sitio_web = trim($_POST['sitio_web'] ?? '');
    $facebook = trim($_POST['facebook'] ?? '');
    $twitter = trim($_POST['twitter'] ?? '');
    $instagram = trim($_POST['instagram'] ?? '');

    if (empty($nombre) || empty($email)) {
        $error = "Nombre y email son obligatorios";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email inválido";
    } else {
        // Verificar email único
        $check = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
        $check->bind_param("si", $email, $usuario_id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = "Este email ya está en uso";
        } else {
            // Verificar nombre único
            $check = $conn->prepare("SELECT id FROM usuarios WHERE nombre = ? AND id != ?");
            $check->bind_param("si", $nombre, $usuario_id);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                $error = "Este nombre de usuario ya está tomado";
            } else {
                $avatar = $usuario['avatar'];

                // Subir nuevo avatar
                if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                    $file = $_FILES['avatar'];
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

                    if (in_array($ext, $allowed) && $file['size'] <= 2 * 1024 * 1024) {
                        $dir = 'img/avatars/';
                        if (!is_dir($dir)) mkdir($dir, 0755, true);

                        $filename = 'avatar_' . $usuario_id . '_' . time() . '.' . $ext;
                        $path = $dir . $filename;

                        if (move_uploaded_file($file['tmp_name'], $path)) {
                            if ($avatar !== 'img/avatar_default.png' && file_exists($avatar)) {
                                @unlink($avatar);
                            }
                            $avatar = $path;
                            $_SESSION['usuario_avatar'] = $avatar;
                        }
                    } else {
                        $error = "Avatar inválido (JPG, PNG, GIF ≤ 2MB)";
                    }
                }

                if (empty($error)) {
                    $sql = "UPDATE usuarios SET 
                            nombre = ?, email = ?, avatar = ?, biografia = ?, 
                            sitio_web = ?, facebook = ?, twitter = ?, instagram = ? 
                            WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ssssssssi", $nombre, $email, $avatar, $biografia, $sitio_web, $facebook, $twitter, $instagram, $usuario_id);

                    if ($stmt->execute()) {
                        $_SESSION['usuario_nombre'] = $nombre;
                        $mensaje = "¡Perfil actualizado con éxito!";
                        // Actualizar datos locales
                        $usuario = array_merge($usuario, compact('nombre','email','avatar','biografia','sitio_web','facebook','twitter','instagram'));
                    } else {
                        $error = "Error al guardar. Intenta de nuevo.";
                    }
                }
            }
        }
    }
}

$fecha_registro = date('d/m/Y', strtotime($usuario['fecha_registro']));
$ultimo_acceso = $usuario['ultimo_acceso'] ? date('d/m/Y H:i', strtotime($usuario['ultimo_acceso'])) : 'Ahora mismo';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mi Perfil - FXJS</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    .profile-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 4rem 0 3rem;
    }
    .avatar {
      width: 160px; height: 160px; object-fit: cover;
      border: 6px solid white;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .avatar-upload {
      position: absolute; bottom: 10px; right: 10px;
      background: #8a2be2; width: 48px; height: 48px;
      border-radius: 50%; display: flex; align-items: center; justify-content: center;
      cursor: pointer; border: 4px solid white; transition: 0.3s;
    }
    .avatar-upload:hover { background: #9d4edd; transform: scale(1.1); }
    .stats-card {
      background: white; border-radius: 20px; padding: 1.8rem;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1); text-align: center;
      transition: all 0.3s;
    }
    .stats-card:hover { transform: translateY(-8px); box-shadow: 0 15px 40px rgba(138,43,226,0.2); }
    .stats-number { font-size: 2.5rem; font-weight: 900; color: #8a2be2; }
    .social-links a {
      display: inline-flex; align-items: center; justify-content: center;
      width: 50px; height: 50px; border-radius: 50%;
      font-size: 1.5rem; margin: 0 8px; transition: 0.3s;
    }
    .social-links a:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
    .badge-premium {
      background: linear-gradient(45deg, #FFD700, #FFA500);
      color: #000; font-weight: bold; padding: 8px 16px; border-radius: 50px;
    }
    body.dark-mode .card, body.dark-mode .stats-card { background: #1a1a1a; border: 1px solid #333; }
  </style>
</head>
<body>

<!-- NAVBAR MODERNA CON AVATAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="index.php">FXJS</a>
    <div class="ms-auto d-flex align-items-center gap-3">
      <a href="favoritos.php" class="btn btn-outline-light"><i class="bi bi-heart-fill"></i></a>
      <a href="descargas.php" class="btn btn-outline-light"><i class="bi bi-download"></i></a>
      
      <div class="dropdown">
        <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
          <img src="<?= $_SESSION['usuario_avatar'] ?? 'img/avatar_default.png' ?>" 
               class="rounded-circle me-2" width="42" height="42" style="object-fit: cover;">
          <span class="d-none d-md-inline fw-bold"><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow">
          <li><a class="dropdown-item" href="perfil.php"><i class="bi bi-person-circle me-2"></i> Mi Perfil</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Cerrar sesión</a></li>
        </ul>
      </div>

      <button id="darkToggle" class="btn rounded-circle" style="width:48px;height:48px;background:#1a0033;border:2px solid #8a2be2;">
        <i class="bi bi-moon-stars-fill" id="darkIcon" style="color:#8a2be2;font-size:1.4rem;"></i>
      </button>
    </div>
  </div>
</nav>

<!-- HEADER DEL PERFIL -->
<div class="profile-header text-center">
  <div class="container position-relative">
    <div class="avatar-container d-inline-block position-relative">
      <img src="<?= htmlspecialchars($usuario['avatar']) ?>" alt="Avatar" class="avatar rounded-circle" id="avatarPreview">
      <label for="avatarInput" class="avatar-upload">
        <i class="bi bi-camera-fill"></i>
      </label>
    </div>
    <h1 class="mt-3 fw-bold display-5"><?= htmlspecialchars($usuario['nombre']) ?></h1>
    <p class="lead opacity-90">
      Miembro desde <?= $fecha_registro ?> 
      <span class="badge-premium ms-2">EDITOR PRO</span>
    </p>
  </div>
</div>

<div class="container my-5">
  <?php if ($mensaje): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <i class="bi bi-check-circle-fill me-2"></i><?= $mensaje ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
      <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <div class="row g-4">
    <!-- ESTADÍSTICAS -->
    <div class="col-lg-4">
      <div class="stats-card">
        <i class="bi bi-heart-fill text-danger fs-1"></i>
        <div class="stats-number"><?= $total_favoritos ?></div>
        <p class="text-muted mb-0">Favoritos</p>
      </div>
      <div class="stats-card mt-3">
        <i class="bi bi-download text-success fs-1"></i>
        <div class="stats-number"><?= $total_descargas ?></div>
        <p class="text-muted mb-0">Descargas</p>
      </div>
      <div class="card mt-4 shadow">
        <div class="card-body text-center">
          <small class="text-muted d-block"><i class="bi bi-clock-history me-2"></i>Último acceso: <?= $ultimo_acceso ?></small>
          <small class="text-muted d-block mt-2"><i class="bi bi-calendar-check me-2"></i>Registrado: <?= $fecha_registro ?></small>
        </div>
      </div>
    </div>

    <!-- FORMULARIO -->
    <div class="col-lg-8">
      <div class="card shadow">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Perfil</h5>
        </div>
        <div class="card-body">
          <form method="POST" enctype="multipart/form-data">
            <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display:none;" onchange="previewAvatar(this)">

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Nombre de usuario *</label>
                <input type="text" name="nombre" class="form-control form-control-lg" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control form-control-lg" value="<?= htmlspecialchars($usuario['email']) ?>" required>
              </div>
            </div>

            <div class="mt-3">
              <label class="form-label">Biografía</label>
              <textarea name="biografia" class="form-control" rows="4" placeholder="Cuéntanos sobre ti..."><?= htmlspecialchars($usuario['biografia']) ?></textarea>
            </div>

            <div class="mt-3">
              <label class="form-label">Sitio Web</label>
              <input type="url" name="sitio_web" class="form-control" value="<?= htmlspecialchars($usuario['sitio_web']) ?>" placeholder="https://tupagina.com">
            </div>

            <div class="mt-4">
              <h6><i class="bi bi-link-45deg me-2"></i>Redes Sociales</h6>
              <div class="row g-3">
                <div class="col-md-4">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-facebook text-primary"></i></span>
                    <input type="text" name="facebook" class="form-control" value="<?= htmlspecialchars($usuario['facebook']) ?>" placeholder="usuario">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-twitter text-info"></i></span>
                    <input type="text" name="twitter" class="form-control" value="<?= htmlspecialchars($usuario['twitter']) ?>" placeholder="@usuario">
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-instagram text-danger"></i></span>
                    <input type="text" name="instagram" class="form-control" value="<?= htmlspecialchars($usuario['instagram']) ?>" placeholder="usuario">
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-4 text-end">
              <a href="index.php" class="btn btn-outline-secondary me-2">Volver</a>
              <button type="submit" class="btn btn-primary btn-lg px-5">Guardar Cambios</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="bg-dark text-white text-center p-4 mt-5">
  <p class="mb-0">© 2025 FXJS. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function previewAvatar(input) {
    if (input.files?.[0]) {
      const reader = new FileReader();
      reader.onload = e => document.getElementById('avatarPreview').src = e.target.result;
      reader.readAsDataURL(input.files[0]);
    }
  }

  // Dark Mode (igual que en el resto del sitio)
  const darkToggle = document.getElementById('darkToggle');
  const darkIcon = document.getElementById('darkIcon');
  if (localStorage.getItem('darkMode') === 'enabled' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.body.classList.add('dark-mode');
    darkIcon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
    darkIcon.style.color = '#ffff00';
  }
  darkToggle?.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    if (document.body.classList.contains('dark-mode')) {
      darkIcon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
      darkIcon.style.color = '#ffff00';
      localStorage.setItem('darkMode', 'enabled');
    } else {
      darkIcon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
      darkIcon.style.color = '#8a2be2';
      localStorage.setItem('darkMode', 'disabled');
    }
  });
</script>
</body>
</html>