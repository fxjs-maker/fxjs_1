// Recursos completos con previews, links reales y tamaños aproximados

// === COLOR CORRECTIONS (XML) ===
const cc1 = { title: "Prime CC", type: "img", fileType: "xml", preview: "img/cc1.png", link: "xml/PrimeCC.xml", sizeBytes: 21000 };
const cc2 = { title: "DARK CC", type: "img", fileType: "xml", preview: "img/cc2.png", link: "xml/DARKCC.xml", sizeBytes: 10000 };
const cc3 = { title: "Premium CC", type: "img", fileType: "xml", preview: "img/cc3.png", link: "xml/PremiumCC.xml", sizeBytes: 14000 };
const cc4 = { title: "LAGOON CC", type: "img", fileType: "xml", preview: "img/cc4.png", link: "xml/lagooncc.xml", sizeBytes: 15000 };
const cc5 = { title: "Cinematic CC", type: "img", fileType: "xml", preview: "img/cc5.png", link: "xml/CinematicCC.xml", sizeBytes: 12000 };
const cc6 = { title: "Bright CC", type: "img", fileType: "xml", preview: "img/cc6.png", link: "xml/brightCC.xml", sizeBytes: 12000 };
const cc7 = { title: "Blur CC", type: "img", fileType: "xml", preview: "img/cc7.png", link: "xml/blurCC.xml", sizeBytes: 15000 };

// === TEXTOS (XML con preview MP4) ===
const texto1 = { title: "Glow Text", type: "mp4", fileType: "xml", preview: "vid/texto1.mp4", link: "xml/Texto1.xml", sizeBytes: 6000 };
const texto2 = { title: "Particle Text", type: "mp4", fileType: "xml", preview: "vid/texto2.mp4", link: "xml/Texto2.xml", sizeBytes: 16000 };
const texto3 = { title: "Line Swipe Text", type: "mp4", fileType: "xml", preview: "vid/texto3.mp4", link: "xml/Texto3.xml", sizeBytes: 18000 };

// === EFECTOS (XML) ===
const efecto1 = { title: "Marco FXJS", type: "img", fileType: "xml", preview: "img/efecto1.png", link: "xml/marcofxjs.xml", sizeBytes: 8000 };
const efecto2 = { title: "Glitchify", type: "mp4", fileType: "xml", preview: "vid/efecto2.mp4", link: "xml/Glitchify.xml", sizeBytes: 22000 };
const efecto3 = { title: "CRT Effect", type: "mp4", fileType: "xml", preview: "vid/efecto3.mp4", link: "xml/crt_effect.xml", sizeBytes: 25000 };

// === MP4 PUROS (descarga directa del video) ===
const breaker_glass = { title: "Breaker Glass", type: "mp4", fileType: "mp4", preview: "vid/breaker_glass.mp4", link: "vid/breaker_glass.mp4", sizeBytes: 2048000 };
const cinematic_noise = { title: "Cinematic Noise", type: "mp4", fileType: "mp4", preview: "vid/cinematic_noise.mp4", link: "vid/cinematic_noise.mp4", sizeBytes: 3150000 };
const fire_transition = { title: "Fire Transition", type: "mp4", fileType: "mp4", preview: "vid/fire_transition.mp4", link: "vid/fire_transition.mp4", sizeBytes: 1540000 };
const glitch1 = { title: "Glitch 1", type: "mp4", fileType: "mp4", preview: "vid/glitch1.mp4", link: "vid/glitch1.mp4", sizeBytes: 160000 };
const glitch2 = { title: "Glitch 2", type: "mp4", fileType: "mp4", preview: "vid/glitch2.mp4", link: "vid/glitch2.mp4", sizeBytes: 520000 };
const glitch3 = { title: "Glitch 3", type: "mp4", fileType: "mp4", preview: "vid/glitch3.mp4", link: "vid/glitch3.mp4", sizeBytes: 5785000 };

// ==================== FUNCIÓN DEL MODAL ====================
function openModal(codigo) {
  const resource = window[codigo];
  if (!resource) {
    alert("Recurso no encontrado");
    return;
  }

  const modalTitle = document.getElementById('modalTitle');
  const modalBody = document.getElementById('modalBody');
  const modalInfo = document.getElementById('modalInfo');
  const downloadBtn = document.getElementById('modalDownload');

  modalTitle.textContent = resource.title;
  modalBody.innerHTML = ''; // limpiar

  // Mostrar preview
  if (resource.type === 'mp4') {
    const video = document.createElement('video');
    video.src = resource.preview;
    video.autoplay = true;
    video.muted = true;
    video.loop = true;
    video.controls = true;
    video.style.maxHeight = '70vh';
    video.style.width = '100%';
    video.style.objectFit = 'contain';
    modalBody.appendChild(video);
  } else if (resource.type === 'img') {
    const img = document.createElement('img');
    img.src = resource.preview;
    img.style.maxHeight = '70vh';
    img.style.width = '100%';
    img.style.objectFit = 'contain';
    modalBody.appendChild(img);
  }

  modalInfo.textContent = `Tipo: ${resource.fileType.toUpperCase()} • Tamaño: ${formatBytes(resource.sizeBytes)}`;
  downloadBtn.href = resource.link;
  downloadBtn.download = resource.title + '.' + resource.fileType;

  const modal = new bootstrap.Modal(document.getElementById('resourceModal'));
  modal.show();
}

// Formatear tamaño
function formatBytes(bytes) {
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / 1048576).toFixed(2) + ' MB';
}

// BUSCADOR FUNCIONANDO PERFECTO
const searchInput = document.getElementById('searchInput');
searchInput.addEventListener('input', () => {
  const query = searchInput.value.toLowerCase().trim();
  const cards = document.querySelectorAll('.resource-card');

  cards.forEach(card => {
    const title = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
    card.style.display = title.includes(query) ? '' : 'none';
  });
});