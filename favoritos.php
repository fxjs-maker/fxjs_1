<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
require "conexion.php";
$usuario_id = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT recurso_codigo FROM favoritos WHERE usuario_id = ? ORDER BY fecha_agregado DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$favoritos = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Favoritos - FXJS</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    .welcome-alert{position:fixed;top:20px;left:50%;transform:translateX(-50%);z-index:9999;box-shadow:0 10px 30px rgba(0,0,0,.3);animation:slideDown .6s ease}
    @keyframes slideDown{from{opacity:0;transform:translateX(-50%) translateY(-50px)}to{opacity:1;transform:translateX(-50%) translateY(0)}}
    .heart-container{position:absolute;top:10px;right:10px;width:48px;height:48px;background:rgba(0,0,0,0.5);backdrop-filter:blur(8px);border-radius:50%;display:flex;align-items:center;justify-content:center;z-index:10;transition:all .3s;box-shadow:0 4px 15px rgba(0,0,0,0.4)}
    .heart-container:hover{background:rgba(0,0,0,0.7);transform:scale(1.15)}
    .favorite-heart{font-size:2.2rem;cursor:pointer;transition:all .35s;color:#e74c3c}
    .favorite-heart.bi-heart:hover{color:#c0392b;transform:scale(1.2)}
    .dark-mode .favorite-heart.bi-heart{color:#666}
    .dark-mode .favorite-heart.bi-heart:hover{color:#e74c3c;transform:scale(1.2)}
    .favorite-heart.bi-heart-fill{color:#e74c3c;animation:likePulse .6s}
    @keyframes likePulse{0%{transform:scale(1)}40%{transform:scale(1.5)}100%{transform:scale(1)}}
    .card{transition:all .3s;border-radius:18px;overflow:hidden;position:relative}
    .card:hover{transform:translateY(-12px);box-shadow:0 30px 60px rgba(0,0,0,.4)!important}
    body.dark-mode{background:#0d0d0d;color:#e4e4e4}
    .dark-mode .card{background:#1a1a1a;border:1px solid #333;box-shadow:0 4px 15px rgba(0,0,0,0.6)}
    .dark-mode .card:hover{box-shadow:0 20px 40px rgba(138,43,226,0.3)!important;border-color:#8a2be2}
    .dark-mode .btn-primary{background:#8a2be2;border-color:#9d4edd}
    .dark-mode footer{background:#000;border-top:1px solid #333}


    /* === TÍTULOS DE LAS TARJETAS LEGIBLES EN MODO OSCURO === */
    .card-title {
      color: #ffffff !important;
      transition: color 0.4s ease;
    }

    /* En modo claro (por defecto) los títulos son oscuros pero con buen contraste */
    body:not(.dark-mode) .card-title {
      color: #212529 !important; /* color original de Bootstrap para texto oscuro */
    }

    /* En modo oscuro: blanco puro y con transición suave */
    .dark-mode .card-title {
      color: #ffffff !important;
    }

    /* Bonus: también aseguramos que el texto del botón y otros elementos se vea bien */
    .dark-mode .card-body {
      background-color: transparent;
    }

    .dark-mode .btn-primary {
      background-color: #8a2be2 !important;
      border-color: #9d4edd !important;
    }

    /* Efecto hover en tarjetas para que resalten más en dark mode */
    .dark-mode .card:hover .card-title {
      color: #e0ccff !important; /* un blanco lila muy sutil al hacer hover */
      text-shadow: 0 0 8px rgba(138, 43, 226, 0.4);
    }

    /* ==================== FOOTER PEGADO AL FONDO SIEMPRE ==================== */
    html, body {
      height: 100%;
    }

    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh; /* muy importante */
    }

    .container.my-5 {
      flex: 1; /* hace que el contenido crezca y empuje el footer abajo */
    }

    /* Si quieres que también funcione perfecto cuando hay muchos recursos y hay scroll */
    footer {
      margin-top: auto;
    }

    /* ==================== FOOTER SIEMPRE ABAJO ==================== */
    html, body {
      height: 100%;
    }
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .container.my-5 {
      flex: 1;
    }
    footer {
      margin-top: auto;
    }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow">
    <div class="container">
      <a class="navbar-brand fw-bold fs-4" href="index.php">FXJS</a>
      <div class="ms-auto d-flex align-items-center">
        <a href="index.php" class="btn btn-outline-light me-3">Volver al inicio</a>
        <button id="darkToggle" class="btn rounded-circle me-3" style="width:48px;height:48px;background:#1a1a1a;border:2px solid #8a2be2;">
          <i class="bi bi-moon-stars-fill" id="darkIcon" style="color:#8a2be2;font-size:1.4rem;"></i>
        </button>
        <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
      </div>
    </div>
  </nav>

  <div class="container my-5">
    <h1 class="text-center display-5 fw-bold mb-5">Mis Favoritos ❤️</h1>

    <?php if (empty($favoritos)): ?>
      <div class="text-center py-5">
        <i class="bi bi-heart fs-1 text-muted"></i>
        <p class="lead mt-3 text-muted">Aún no tienes favoritos</p>
        <a href="index.php" class="btn btn-primary">Explorar recursos</a>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php
        // Datos reales de cada recurso (mismos que en index.php)
        $recursos = [
          'cc1' => ['Prime CC', 'img/cc1.png', 'xml/PrimeCC.xml', '21 KB', 'XML'],
          'cc2' => ['DARK CC', 'img/cc2.png', 'xml/DARKCC.xml', '10 KB', 'XML'],
          'cc3' => ['Premium CC', 'img/cc3.png', 'xml/PremiumCC.xml', '14 KB', 'XML'],
          'cc4' => ['LAGOON CC', 'img/cc4.png', 'xml/lagooncc.xml', '15 KB', 'XML'],
          'cc5' => ['Cinematic CC', 'img/cc5.png', 'xml/CinematicCC.xml', '12 KB', 'XML'],
          'cc6' => ['Bright CC', 'img/cc6.png', 'xml/brightCC.xml', '12 KB', 'XML'],
          'cc7' => ['Blur CC', 'img/cc7.png', 'xml/blurCC.xml', '15 KB', 'XML'],
          'texto1' => ['Glow Text', 'vid/texto1.mp4', 'xml/Texto1.xml', '6 KB', 'XML'],
          'texto2' => ['Particle Text', 'vid/texto2.mp4', 'xml/Texto2.xml', '16 KB', 'XML'],
          'texto3' => ['Line Swipe Text', 'vid/texto3.mp4', 'xml/Texto3.xml', '18 KB', 'XML'],
          'efecto1' => ['Marco FXJS', 'img/efecto1.png', 'xml/marcofxjs.xml', '8 KB', 'XML'],
          'efecto2' => ['Glitchify', 'vid/efecto2.mp4', 'xml/Glitchify.xml', '22 KB', 'XML'],
          'efecto3' => ['CRT Effect', 'vid/efecto3.mp4', 'xml/crt_effect.xml', '25 KB', 'XML'],
          'breaker_glass' => ['Breaker Glass', 'vid/breaker_glass.mp4', 'vid/breaker_glass.mp4', '204 KB', 'MP4', '00:02'],
          'cinematic_noise' => ['Cinematic Noise', 'vid/cinematic_noise.mp4', 'vid/cinematic_noise.mp4', '3.02 MB', 'MP4', '01:00'],
          'fire_transition' => ['Fire Transition', 'vid/fire_transition.mp4', 'vid/fire_transition.mp4', '1.54 MB', 'MP4', '00:11'],
          'glitch1' => ['Glitch 1', 'vid/glitch1.mp4', 'vid/glitch1.mp4', '163 KB', 'MP4', '00:01'],
          'glitch2' => ['Glitch 2', 'vid/glitch2.mp4', 'vid/glitch2.mp4', '520 KB', 'MP4', '00:12'],
          'glitch3' => ['Glitch 3', 'vid/glitch3.mp4', 'vid/glitch3.mp4', '5.78 MB', 'MP4', '00:17']
        ];

        foreach ($favoritos as $fav) {
          $cod = $fav['recurso_codigo'];
          if (isset($recursos[$cod])) {
            $r = $recursos[$cod];
            $titulo = $r[0];
            $preview = $r[1];
            $download = $r[2];
            $isVideo = str_ends_with($preview, '.mp4');
            $media = $isVideo
              ? "<video class='card-img-top' src='$preview' autoplay muted loop playsinline style='height:230px;object-fit:cover;'></video>"
              : "<img src='$preview' class='card-img-top' alt='$titulo' style='height:230px;object-fit:cover;'>";

            echo "<div class='col-6 col-md-4 col-lg-3 resource-card'>
                    <div class='card h-100 shadow position-relative'>
                      $media
                      <div class='card-body text-center p-3'>
                        <h6 class='card-title fw-bold mb-3'>$titulo</h6>
                        <button class='btn btn-primary w-100' onclick=\"openModal('$cod', '$titulo', '$preview', '$download')\">Ver detalles</button>
                        <div class='heart-container'>
                          <i class='bi bi-heart-fill favorite-heart' data-codigo='$cod' onclick='event.stopPropagation();toggleFavorito(\"$cod\")'></i>
                        </div>
                      </div>
                    </div>
                  </div>";
          }
        }
        ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- MODAL (igual que en index.php) -->
  <div class="modal fade" id="resourceModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
        <div class="modal-header bg-primary text-white border-0" style="border-radius:20px 20px 0 0;">
          <h5 class="modal-title fw-bold" id="modalTitle">Recurso</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center p-5">
          <div id="modalMediaContainer"></div>
        </div>
        <div class="modal-footer justify-content-center border-0 bg-light" style="border-radius:0 0 20px 20px;">
          <a href="#" id="modalDownload" class="btn btn-success btn-lg px-5 shadow fw-bold">
            <i class="bi bi-download me-2"></i> DESCARGAR
          </a>
        </div>
      </div>
    </div>
  </div>

  <footer class="bg-dark text-white text-center p-4 mt-5">
    <p class="mb-0">© 2025 FXJS. All rights reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const loggedIn = <?= isset($_SESSION['usuario_id']) ? 'true' : 'false' ?>;

  // ==================== TODOS LOS RECURSOS ====================
  const recursos = {
    'cc1': ['Prime CC', 'img/cc1.png', 'xml/PrimeCC.xml', '21 KB', 'XML'],
    'cc2': ['DARK CC', 'img/cc2.png', 'xml/DARKCC.xml', '10 KB', 'XML'],
    'cc3': ['Premium CC', 'img/cc3.png', 'xml/PremiumCC.xml', '14 KB', 'XML'],
    'cc4': ['LAGOON CC', 'img/cc4.png', 'xml/lagooncc.xml', '15 KB', 'XML'],
    'cc5': ['Cinematic CC', 'img/cc5.png', 'xml/CinematicCC.xml', '12 KB', 'XML'],
    'cc6': ['Bright CC', 'img/cc6.png', 'xml/brightCC.xml', '12 KB', 'XML'],
    'cc7': ['Blur CC', 'img/cc7.png', 'xml/blurCC.xml', '15 KB', 'XML'],
    'texto1': ['Glow Text', 'vid/texto1.mp4', 'xml/Texto1.xml', '6 KB', 'XML'],
    'texto2': ['Particle Text', 'vid/texto2.mp4', 'xml/Texto2.xml', '16 KB', 'XML'],
    'texto3': ['Line Swipe Text', 'vid/texto3.mp4', 'xml/Texto3.xml', '18 KB', 'XML'],
    'efecto1': ['Marco FXJS', 'img/efecto1.png', 'xml/marcofxjs.xml', '8 KB', 'XML'],
    'efecto2': ['Glitchify', 'vid/efecto2.mp4', 'xml/Glitchify.xml', '22 KB', 'XML'],
    'efecto3': ['CRT Effect', 'vid/efecto3.mp4', 'xml/crt_effect.xml', '25 KB', 'XML'],
    'breaker_glass': ['Breaker Glass', 'vid/breaker_glass.mp4', 'vid/breaker_glass.mp4', '204 KB', 'MP4', '00:02'],
    'cinematic_noise': ['Cinematic Noise', 'vid/cinematic_noise.mp4', 'vid/cinematic_noise.mp4', '3.02 MB', 'MP4', '01:00'],
    'fire_transition': ['Fire Transition', 'vid/fire_transition.mp4', 'vid/fire_transition.mp4', '1.54 MB', 'MP4', '00:11'],
    'glitch1': ['Glitch 1', 'vid/glitch1.mp4', 'vid/glitch1.mp4', '163 KB', 'MP4', '00:01'],
    'glitch2': ['Glitch 2', 'vid/glitch2.mp4', 'vid/glitch2.mp4', '520 KB', 'MP4', '00:12'],
    'glitch3': ['Glitch 3', 'vid/glitch3.mp4', 'vid/glitch3.mp4', '5.78 MB', 'MP4', '00:17']
  };

  // ==================== FUNCIÓN OPEN MODAL (CORREGIDA) ====================
  function openModal(cod, titulo, preview, download) {
    // Título
    document.getElementById('modalTitle').textContent = titulo;

    // Info (tipo + tamaño + duración si existe)
    const data = recursos[cod];
    const info = `<strong>${data[4]}${data[5] ? ' • ' + data[5] : ''}</strong> • ${data[3]}`;
    document.getElementById('modalInfo').innerHTML = info;

    // Preview (video o imagen)
    const container = document.getElementById('modalMediaContainer');
    if (preview.endsWith('.mp4')) {
      container.innerHTML = `<video src="${preview}" controls autoplay loop class="rounded shadow" style="max-width:100%;max-height:65vh;"></video>`;
    } else {
      container.innerHTML = `<img src="${preview}" class="img-fluid rounded shadow" style="max-width:100%;max-height:70vh;object-fit:contain;">`;
    }

    // Botón descargar
    const link = document.getElementById('modalDownload');
    link.href = `download.php?cod=${cod}`;

    // ANIMACIÓN +1 Y CONTADOR
    const badge = document.getElementById('downloadBadge');
    badge.style.display = 'none';

    link.onclick = function(e) {
      badge.style.display = 'block';
      badge.style.animation = 'none';
      setTimeout(() => badge.style.animation = 'pulse 0.6s ease-out', 10);

      const contador = document.getElementById('descargasCounter');
      if (contador) {
        contador.textContent = (parseInt(contador.textContent) || 0) + 1;
      }
    };

    // Abrir modal
    new bootstrap.Modal(document.getElementById('resourceModal')).show();
  }

  // ==================== FAVORITOS ====================
  function toggleFavorito(cod) {
    if (!loggedIn) {
      if (confirm("Necesitas iniciar sesión para agregar a favoritos")) location.href = "login.php";
      return;
    }
    fetch('toggle_favorito.php', {
      method: 'POST',
      body: 'codigo=' + cod,
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' }
    })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        const heart = document.querySelector(`.favorite-heart[data-codigo="${cod}"]`);
        heart.classList.toggle('bi-heart');
        heart.classList.toggle('bi-heart-fill');
      }
    });
  }

  // Cargar favoritos al entrar
  if (loggedIn) {
    fetch('get_favoritos.php')
      .then(r => r.json())
      .then(favs => {
        favs.forEach(cod => {
          const heart = document.querySelector(`.favorite-heart[data-codigo="${cod}"]`);
          if (heart) heart.classList.replace('bi-heart', 'bi-heart-fill');
        });
      });
  }

  // ==================== BUSCADOR ====================
  document.getElementById('searchInput')?.addEventListener('input', function() {
    const term = this.value.toLowerCase().trim();
    document.querySelectorAll('.resource-card').forEach(card => {
      const title = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
      const tags = (card.dataset.tags || '').toLowerCase();
      card.style.display = (title.includes(term) || tags.includes(term)) ? '' : 'none';
    });
  });

  // ==================== DARK MODE ====================
  const darkToggle = document.getElementById('darkToggle');
  const darkIcon = document.getElementById('darkIcon');

  if (localStorage.getItem('darkMode') === 'enabled' || 
      (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.body.classList.add('dark-mode');
    darkIcon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
    darkIcon.style.color = '#ffff00';
  }

  darkToggle.addEventListener('click', () => {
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