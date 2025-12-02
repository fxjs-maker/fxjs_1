<?php 
session_start(); 
require "conexion.php"; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FXJS - Recursos de edición</title>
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
    .section-title{font-size:2rem;font-weight:900;border-bottom:5px solid #FFFFFF;padding-bottom:10px;margin:40px 0 30px;display:inline-block}
    body.dark-mode{background:#0d0d0d;color:#e4e4e4}
    .dark-mode .bg-dark{background:#000!important}
    .dark-mode .bg-primary{background:linear-gradient(135deg,#1a0033,#000)!important}
    .dark-mode .navbar{border-bottom:1px solid #333}
    .dark-mode .card{background:#1a1a1a;border:1px solid #333;box-shadow:0 4px 15px rgba(0,0,0,0.6)}
    .dark-mode .card:hover{box-shadow:0 20px 40px rgba(138,43,226,0.3)!important;border-color:#8a2be2}
    .dark-mode .section-title{color:#FFFFFF;border-bottom:5px solid #8a2be2}
    .dark-mode .btn-primary{background:#8a2be2;border-color:#9d4edd}
    .dark-mode #searchInput{background:#1e0033!important;border:2px solid #8a2be2!important;color:#fff!important}
    .dark-mode #searchInput::placeholder{color:#c8a2ff!important}
    .dark-mode footer{background:#000;border-top:1px solid #333}
    .card-title{color:#ffffff !important;transition:color .4s}
    body:not(.dark-mode) .card-title{color:#212529 !important}
    .dark-mode .card-title{color:#ffffff !important}
    .dark-mode .btn-primary{background-color:#8a2be2 !important;border-color:#9d4edd !important}
    .dark-mode .card:hover .card-title{color:#e0ccff !important;text-shadow:0 0 8px rgba(138,43,226,0.4)}
  </style>
</head>
<body>

  
  <?php if (isset($_SESSION['usuario_id']) && isset($_GET['welcome'])): ?>
    <div class="alert alert-success welcome-alert alert-dismissible fade show text-center fw-bold fs-5" role="alert">
      <?= ($_GET['welcome'] === 'new') ? "¡Bienvenido por primera vez, " . htmlspecialchars($_SESSION['usuario_nombre']) . "!" : "¡Bienvenido de nuevo, " . htmlspecialchars($_SESSION['usuario_nombre']) . "!" ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <header class="bg-dark text-white py-4 text-center">
    <h1 class="display-5 fw-bold">FXJS Recursos de edición</h1>
    <p class="lead">Descarga ejemplos, audios, videos y mucho más...</p>
  </header>

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4" href="index.php">FXJS</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto align-items-center">

        <!-- CATEGORÍAS -->
        <li class="nav-item dropdown me-4">
          <a class="nav-link dropdown-toggle fs-5 fw-semibold" href="#" data-bs-toggle="dropdown">Categorías</a>
          <ul class="dropdown-menu shadow border-0 rounded-3">
            <li><a class="dropdown-item py-2" href="#cc">Color Corrections (CC)</a></li>
            <li><a class="dropdown-item py-2" href="#textos">Textos</a></li>
            <li><a class="dropdown-item py-2" href="#efectos">Efectos</a></li>
            <li><a class="dropdown-item py-2" href="#mp4">MP4 / Transiciones</a></li>
          </ul>
        </li>

        <!-- USUARIO LOGUEADO -->
        <?php if (isset($_SESSION['usuario_id'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-white p-0" href="#" data-bs-toggle="dropdown" style="border:none;">
              <img src="<?= htmlspecialchars($_SESSION['usuario_avatar'] ?? 'img/avatar_default.png') ?>" 
                   class="rounded-circle shadow-sm" width="42" height="42" style="object-fit:cover; border:3px solid rgba(255,255,255,0.4);">
              <span class="fw-bold d-none d-md-inline"><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" style="border-radius:15px; overflow:hidden; min-width:220px;">
              <li class="dropdown-header text-center py-3 bg-light">
                <img src="<?= htmlspecialchars($_SESSION['usuario_avatar'] ?? 'img/avatar_default.png') ?>" class="rounded-circle mb-2" width="60" height="60" style="object-fit:cover;">
                <div class="fw-bold"><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></div>
                <small class="text-muted">Editor Pro</small>
              </li>
              <li><hr class="dropdown-divider my-1"></li>
              <li><a class="dropdown-item py-3" href="perfil.php"><i class="bi bi-person-circle me-3"></i>Mi Perfil</a></li>
              <li><a class="dropdown-item py-3" href="favoritos.php"><i class="bi bi-heart-fill me-3 text-danger"></i>Mis Favoritos</a></li>
              <li><a class="dropdown-item py-3" href="descargas.php"><i class="bi bi-download me-3 text-success"></i>Mis Descargas</a></li>
              <li><hr class="dropdown-divider my-1"></li>
              <li><a class="dropdown-item py-3 text-danger fw-bold" href="logout.php"><i class="bi bi-box-arrow-right me-3"></i>Cerrar sesión</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a href="login.php" class="btn btn-outline-light btn-lg px-4 rounded-pill">Iniciar sesión</a>
          </li>
        <?php endif; ?>

      </ul>
    </div>

    <!-- BOTÓN MODO OSCURO -->
    <div class="ms-3">
      <button id="darkToggle" class="btn btn-dark rounded-circle shadow-sm d-flex align-items-center justify-content-center" 
              style="width:50px; height:50px; border:2px solid #8a2be2; background: rgba(0,0,0,0.6); backdrop-filter: blur(10px);">
        <i class="bi bi-moon-stars-fill transition" id="darkIcon" style="font-size:1.5rem; color:#8a2be2;"></i>
      </button>
    </div>
  </div>

    <?php if (isset($_SESSION['usuario_id'])): ?>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center" href="descargas.php">
          <i class="bi bi-download me-2 text-success"></i>
          <span class="ms-1">Mis Descargas</span>
          <span class="badge bg-success ms-2" id="descargasCounter">
            <?php
              $count = 0;
              $res = $conn->query("SELECT COUNT(*) FROM descargas WHERE usuario_id = " . (int)$_SESSION['usuario_id']);
              if ($res) {
                $row = $res->fetch_row();
                $count = $row ? $row[0] : 0;
              }
              echo $count;
            ?>
          </span>
        </a>
      </li>
    <?php endif; ?>
  </nav>

  <!-- BUSCADOR -->
  <div class="container my-5">
    <div class="position-relative mb-4" style="max-width:700px;margin:0 auto;">
      <input type="text" id="searchInput" class="form-control form-control-lg shadow-sm rounded-pill pe-5" 
             placeholder="Search CC, efectos, textos, transiciones y más..." autocomplete="off" 
             style="border: 2px solid #8a2be2; font-size: 1.1rem;">
      <i class="bi bi-search position-absolute end-0 top-50 translate-middle-y me-4 text-muted" style="font-size:1.4rem;"></i>
    </div>
  </div>

  <div class="container pb-5">
   
    
    <!-- COLOR CORRECTIONS -->
    <section id="cc" class="mb-5">
      <h2 class="section-title text-primary">Color Corrections (CC)</h2>
      <div class="row g-4">
        <?php renderCard('cc1', 'Prime CC', 'img/cc1.png', 'xml/PrimeCC.xml', 'cc prime color correction xml'); ?>
        <?php renderCard('cc2', 'DARK CC', 'img/cc2.png', 'xml/DARKCC.xml', 'cc dark xml'); ?>
        <?php renderCard('cc3', 'Premium CC', 'img/cc3.png', 'xml/PremiumCC.xml', 'cc premium xml'); ?>
        <?php renderCard('cc4', 'LAGOON CC', 'img/cc4.png', 'xml/lagooncc.xml', 'cc lagoon xml'); ?>
        <?php renderCard('cc5', 'Cinematic CC', 'img/cc5.png', 'xml/CinematicCC.xml', 'cc cinematic xml'); ?>
        <?php renderCard('cc6', 'Bright CC', 'img/cc6.png', 'xml/brightCC.xml', 'cc bright xml'); ?>
        <?php renderCard('cc7', 'Blur CC', 'img/cc7.png', 'xml/blurCC.xml', 'cc blur xml'); ?>
      </div>
    </section>

    <!-- TEXTOS -->
    <section id="textos" class="mb-5">
      <h2 class="section-title text-primary">Textos</h2>
      <div class="row g-4">
        <?php renderCard('texto1', 'Glow Text', 'vid/texto1.mp4', 'xml/Texto1.xml', 'texto glow animation'); ?>
        <?php renderCard('texto2', 'Particle Text', 'vid/texto2.mp4', 'xml/Texto2.xml', 'texto particle'); ?>
        <?php renderCard('texto3', 'Line Swipe Text', 'vid/texto3.mp4', 'xml/Texto3.xml', 'texto swipe line'); ?>
      </div>
    </section>

    <!-- EFECTOS -->
    <section id="efectos" class="mb-5">
      <h2 class="section-title text-primary">Efectos</h2>
      <div class="row g-4">
        <?php renderCard('efecto1', 'Marco FXJS', 'img/efecto1.png', 'xml/marcofxjs.xml', 'marco fxjs'); ?>
        <?php renderCard('efecto2', 'Glitchify', 'vid/efecto2.mp4', 'xml/Glitchify.xml', 'glitch efecto'); ?>
        <?php renderCard('efecto3', 'CRT Effect', 'vid/efecto3.mp4', 'xml/crt_effect.xml', 'crt retro efecto'); ?>
      </div>
    </section>

    <!-- MP4 / TRANSICIONES -->
    <section id="mp4" class="mb-5">
      <h2 class="section-title text-primary">MP4 / Transiciones y Efectos</h2>
      <div class="row g-4">
        <?php renderCard('breaker_glass', 'Breaker Glass', 'vid/breaker_glass.mp4', 'vid/breaker_glass.mp4', 'glass break transition mp4'); ?>
        <?php renderCard('cinematic_noise', 'Cinematic Noise', 'vid/cinematic_noise.mp4', 'vid/cinematic_noise.mp4', 'noise cinematic overlay'); ?>
        <?php renderCard('fire_transition', 'Fire Transition', 'vid/fire_transition.mp4', 'vid/fire_transition.mp4', 'fire transition'); ?>
        <?php renderCard('glitch1', 'Glitch 1', 'vid/glitch1.mp4', 'vid/glitch1.mp4', 'glitch'); ?>
        <?php renderCard('glitch2', 'Glitch 2', 'vid/glitch2.mp4', 'vid/glitch2.mp4', 'glitch'); ?>
        <?php renderCard('glitch3', 'Glitch 3', 'vid/glitch3.mp4', 'vid/glitch3.mp4', 'glitch'); ?>
      </div>
    </section>
  </div>

  <?php
  function renderCard($cod, $titulo, $preview, $download, $tags = '') {
    $isVideo = str_ends_with($preview, '.mp4');
    $media = $isVideo
      ? "<video class='card-img-top' src='$preview' autoplay muted loop playsinline style='height:230px;object-fit:cover;'></video>"
      : "<img src='$preview' class='card-img-top' alt='$titulo' style='height:230px;object-fit:cover;'>";
    echo "<div class='col-6 col-md-4 col-lg-3 resource-card' data-tags='$tags'>
            <div class='card h-100 shadow position-relative'>
              $media
              <div class='card-body text-center p-3'>
                <h6 class='card-title fw-bold mb-3'>$titulo</h6>
                <button class='btn btn-primary w-100' onclick=\"openModal('$cod', '$titulo', '$preview', '$download')\">Ver detalles</button>
                <div class='heart-container'>
                  <i class='bi " . (isset($_SESSION['usuario_id']) ? 'bi-heart favorite-heart' : 'bi-heart-fill') . "' data-codigo='$cod' onclick='event.stopPropagation();toggleFavorito(\"$cod\")'></i>
                </div>
              </div>
            </div>
          </div>";
  }
  ?>

  <!-- MODAL -->
  <div class="modal fade" id="resourceModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content border-0 shadow-lg" style="border-radius:20px;">
      <div class="modal-header bg-primary text-white border-0" style="border-radius:20px 20px 0 0;">
        <h5 class="modal-title fw-bold" id="modalTitle">Recurso</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center p-5">
        <div id="modalMediaContainer"></div>
        <div class="mt-4 text-muted">
          <small id="modalInfo"></small>
        </div>
      </div>
      <div class="modal-footer justify-content-center border-0 bg-light" style="border-radius:0 0 20px 20px;">
        <a href="#" id="modalDownload" class="btn btn-success btn-lg px-5 shadow fw-bold position-relative">
          <i class="bi bi-download me-2"></i>
          <span>DESCARGAR</span>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="downloadBadge" style="font-size:0.7rem;display:none;">
            +1
            <span class="visually-hidden">nueva descarga</span>
          </span>
        </a>
      </div>
    </div>
  </div>
</div>

  <!-- Cierre correcto del modal -->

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