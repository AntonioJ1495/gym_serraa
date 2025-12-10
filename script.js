// Verificar que el script se carga
console.log('=== script.js CARGADO ===');

// Preloader
window.addEventListener('load', () => {
  document.getElementById('preloader').classList.add('hidden');
});

// Menú Hamburguesa + animación
(function() {
  const menuToggle = document.getElementById('menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  if (menuToggle && mobileMenu) {
    menuToggle.addEventListener('click', () => {
      const isHidden = mobileMenu.classList.contains('hidden');
      mobileMenu.classList.toggle('hidden');
      if (isHidden) {
        mobileMenu.classList.add('open');
      } else {
        mobileMenu.classList.remove('open');
      }
    });
  }
})();

// Navbar shrink / glass intensify on scroll
const navbar = document.querySelector('header.navbar');
if (navbar) {
  window.addEventListener('scroll', () => {
    if (window.scrollY > 10) {
      navbar.classList.add('navbar-scrolled');
    } else {
      navbar.classList.remove('navbar-scrolled');
    }
  });
}

// Animaciones Fade-in
function initAnimations() {
  const sections = document.querySelectorAll('.animate-fade-in');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  });
  sections.forEach(section => observer.observe(section));
}

// Contador
const counters = document.querySelectorAll('.counter');
const countObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const target = +entry.target.getAttribute('data-target');
      let count = 0;
      const updateCount = () => {
        if (count < target) {
          count += Math.ceil(target / 50);
          entry.target.innerText = count;
          setTimeout(updateCount, 20);
        } else {
          entry.target.innerText = target;
        }
      };
      updateCount();
    }
  });
});
counters.forEach(counter => countObserver.observe(counter));

// Tabs de Horarios
function initHorariosTabs() {
  const tabs = document.querySelectorAll('.horario-tab');
  const panels = document.querySelectorAll('.horario-content');
  if (!tabs.length || !panels.length) return;

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const targetId = tab.getAttribute('data-target');

      // Desactivar todos los tabs
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      // Ocultar todos los paneles
      panels.forEach(p => {
        p.classList.remove('active');
        p.classList.add('hidden');
      });

      // Mostrar panel objetivo
      const targetPanel = document.getElementById(targetId);
      if (targetPanel) {
        targetPanel.classList.remove('hidden');
        targetPanel.classList.add('active');
      }
    });
  });
}
document.addEventListener('DOMContentLoaded', initHorariosTabs);

// Filtros de Galería
function initGalleryFilters() {
  const filterBar = document.querySelector('.gallery-filter');
  const items = Array.from(document.querySelectorAll('.gallery-grid .gallery-item'));
  if (!filterBar || !items.length) return;

  filterBar.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-filter]');
    if (!btn) return;
    const filter = btn.getAttribute('data-filter');

    // Actualiza estilos activos
    filterBar.querySelectorAll('[data-filter]').forEach(b => {
      b.classList.toggle('bg-blue-600', b === btn);
      b.classList.toggle('text-white', b === btn);
      b.classList.toggle('bg-gray-200', b !== btn);
      b.classList.toggle('text-gray-800', b !== btn);
    });

    items.forEach(item => {
      const cat = item.getAttribute('data-category');
      const show = filter === 'all' || cat === filter;
      item.style.display = show ? '' : 'none';
    });

    // Recolecta nuevamente las imágenes visibles para navegación del lightbox
    collectGallery();
    // Si el índice actual quedó fuera por el filtro, reajustar
    if (currentLightboxIndex >= galleryNodes.length) currentLightboxIndex = galleryNodes.length - 1;
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initGalleryFilters();
  collectGallery();
  initBookingForm();
  initBlog();
  initChatbotAssistant();
});

// Carrusel Inicio
new Swiper('.mySwiper', {
  loop: true,
  pagination: { el: '.swiper-pagination' },
  navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
  autoplay: { delay: 5000 },
});

// Carrusel Testimonios
new Swiper('.testimoniosSwiper', {
  loop: true,
  pagination: { el: '.swiper-pagination' },
  navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
  autoplay: { delay: 4000 },
  slidesPerView: 1,
  spaceBetween: 20,
  breakpoints: {
    768: { slidesPerView: 2 },
    1024: { slidesPerView: 3 }
  }
});

// Lightbox
let galleryNodes = [];
let currentLightboxIndex = -1;

function collectGallery() {
  galleryNodes = Array.from(document.querySelectorAll('.gallery-grid .gallery-item img'));
}

function openLightboxFromElement(el) {
  if (!galleryNodes.length) collectGallery();
  const idx = galleryNodes.indexOf(el);
  currentLightboxIndex = idx >= 0 ? idx : 0;
  updateLightboxImage();
  const lightbox = document.getElementById('lightbox');
  lightbox.style.display = 'flex';
}

function updateLightboxImage() {
  if (!galleryNodes.length || currentLightboxIndex < 0) return;
  const img = document.getElementById('lightbox-img');
  img.src = galleryNodes[currentLightboxIndex].src;
  img.alt = galleryNodes[currentLightboxIndex].alt || 'Imagen de galería';
}

function closeLightbox(event) {
  if (event) event.stopPropagation();
  const lightbox = document.getElementById('lightbox');
  lightbox.style.display = 'none';
}

function prevLightbox() {
  if (!galleryNodes.length) return;
  currentLightboxIndex = (currentLightboxIndex - 1 + galleryNodes.length) % galleryNodes.length;
  updateLightboxImage();
}
function nextLightbox() {
  if (!galleryNodes.length) return;
  currentLightboxIndex = (currentLightboxIndex + 1) % galleryNodes.length;
  updateLightboxImage();
}

document.addEventListener('keydown', (e) => {
  const isOpen = document.getElementById('lightbox').style.display === 'flex';
  if (!isOpen) return;
  if (e.key === 'Escape') closeLightbox(e);
  if (e.key === 'ArrowLeft') prevLightbox();
  if (e.key === 'ArrowRight') nextLightbox();
});

// Accordion FAQs
function toggleAccordion(el) {
  const item = el.classList.contains('faq-item') ? el : el.closest('.faq-item') || el;
  const content = item.querySelector('.accordion-content');
  const isOpen = item.classList.contains('open');

  if (isOpen) {
    // Set current height to allow smooth collapse
    content.style.maxHeight = content.scrollHeight + 'px';
    requestAnimationFrame(() => {
      item.classList.remove('open');
      content.classList.remove('open');
      content.style.maxHeight = '0';
    });
  } else {
    item.classList.add('open');
    content.classList.add('open');
    content.style.maxHeight = content.scrollHeight + 'px';
  }

  // Update aria-expanded if present
  const toggleBtn = item.querySelector('[aria-expanded]');
  if (toggleBtn) toggleBtn.setAttribute('aria-expanded', String(!isOpen));
}

// Scroll suave al inicio y mitigación de retorno
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('a[href="#inicio"]').forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  });

  // En algunos navegadores, forzar repintado del hero al volver arriba
  let ticking = false;
  window.addEventListener('scroll', () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => {
      if (window.scrollY < 2) {
        const hero = document.getElementById('inicio');
        if (hero) {
          // Ajuste ligero para asegurar que el fondo se repinte correctamente
          const current = getComputedStyle(hero).backgroundPosition;
          hero.style.backgroundPosition = current;
        }
      }
      ticking = false;
    });
  });
});

// Validación Formulario
function validateForm(event) {
  event.preventDefault();
  const nombre = document.getElementById('nombre').value;
  const correo = document.getElementById('correo').value;
  const mensaje = document.getElementById('mensaje').value;
  if (nombre && correo.includes('@') && mensaje) {
    document.getElementById('form-message').classList.remove('hidden');
    // Simular envío
    setTimeout(() => {
      document.getElementById('form-message').classList.add('hidden');
      document.getElementById('contact-form').reset();
    }, 3000);
  } else {
    alert('Por favor, completa todos los campos correctamente.');
  }
}

// Reserva de Clase: validación y confirmación
function initBookingForm() {
  const form = document.getElementById('booking-form');
  const messageEl = document.getElementById('booking-message');
  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = document.getElementById('booking-name').value.trim();
    const phone = document.getElementById('booking-phone').value.trim();
    const email = document.getElementById('booking-email').value.trim();
    const klass = document.getElementById('booking-class').value;
    const level = document.getElementById('booking-level').value;
    const dateStr = document.getElementById('booking-date').value;
    const time = document.getElementById('booking-time').value;

    if (!name || !phone || !klass || !level || !dateStr || !time) {
      alert('Por favor, completa todos los campos requeridos.');
      return;
    }

    // Validar fecha no pasada
    const today = new Date();
    today.setHours(0,0,0,0);
    const selected = new Date(dateStr);
    if (selected < today) {
      alert('Selecciona una fecha válida (no pasada).');
      return;
    }

    // Validación simple de email si se proporciona
    if (email && !email.includes('@')) {
      alert('Ingresa un correo válido o deja el campo vacío.');
      return;
    }

    // Simular registro de reserva y mostrar confirmación
    if (messageEl) messageEl.classList.remove('hidden');

    // Reset después de unos segundos
    setTimeout(() => {
      form.reset();
      if (messageEl) messageEl.classList.add('hidden');
    }, 3000);
  });
}

// Calculadora IMC
function calcularIMC() {
  const peso = parseFloat(document.getElementById('peso').value);
  const altura = parseFloat(document.getElementById('altura').value) / 100;
  if (peso && altura) {
    const imc = (peso / (altura * altura)).toFixed(2);
    let categoria = '';
    if (imc < 18.5) categoria = 'Bajo peso';
    else if (imc < 25) categoria = 'Normal';
    else if (imc < 30) categoria = 'Sobrepeso';
    else categoria = 'Obesidad';
    document.getElementById('imc-result').innerText = `IMC: ${imc} - ${categoria}`;
  } else {
    alert('Ingresa valores válidos.');
  }
}

// Blog: filtros, búsqueda y carga progresiva
function initBlog() {
  const filterButtons = Array.from(document.querySelectorAll('.blog-filter'));
  const searchInput = document.getElementById('blog-search');
  const cards = Array.from(document.querySelectorAll('.blog-grid .article-card'));
  const loadMoreBtn = document.getElementById('blog-load-more');
  if (!cards.length) return;

  let currentFilter = 'all';
  let searchTerm = '';
  let visibleCount = 6;

  function applyFilters() {
    const matches = cards.filter(card => {
      const cat = (card.getAttribute('data-cat') || '').toLowerCase();
      const title = (card.getAttribute('data-title') || '').toLowerCase();
      const textMatch = !searchTerm || title.includes(searchTerm);
      const catMatch = currentFilter === 'all' || cat === currentFilter;
      return textMatch && catMatch;
    });

    // Primero ocultar todas
    cards.forEach(c => { c.style.display = 'none'; });

    // Mostrar hasta visibleCount
    matches.slice(0, visibleCount).forEach(c => { c.style.display = ''; });

    // Mostrar/ocultar botón Ver más
    if (loadMoreBtn) {
      loadMoreBtn.style.display = matches.length > visibleCount ? '' : 'none';
    }
  }

  // Filtros por categoría
  filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      filterButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      currentFilter = btn.getAttribute('data-filter');
      visibleCount = 6; // reset al cambiar filtro
      applyFilters();
    });
  });

  // Búsqueda en tiempo real
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      searchTerm = (e.target.value || '').toLowerCase();
      visibleCount = 6; // reset al buscar
      applyFilters();
    });
  }

  // Ver más
  if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', () => {
      visibleCount += 6;
      applyFilters();
    });
  }

  // Inicial
  applyFilters();
}

// Asistente conversacional
function initChatbotAssistant() {
  const toggle = document.getElementById('chatbot-toggle');
  const widget = document.getElementById('chatbot-widget');
  const closeBtn = document.getElementById('chatbot-close');
  const messagesContainer = document.getElementById('chatbot-messages');
  const typingIndicator = document.getElementById('chatbot-typing');
  const form = document.getElementById('chatbot-form');
  const input = document.getElementById('chatbot-input');
  const suggestionBox = document.getElementById('chatbot-suggestions');
  const audioToggle = document.getElementById('chatbot-audio-toggle');

  if (!toggle || !widget || !messagesContainer || !form || !input) return;

  let isOpen = false;
  let hasGreeted = false;
  let pendingResponse;
  let voiceEnabled = true;
  const speechSupported = 'speechSynthesis' in window;
  let isListening = false;

  const knowledgeBase = [
    {
      keywords: ['hola', 'buenas', 'saludo', 'hey'],
      response: '¡Hola! Soy Gerard, tu asistente virtual. ¿En qué puedo ayudarte hoy?'
    },
    {
      keywords: ['horario', 'hora', 'abren', 'cierran', 'cierre', 'abrir'],
      response: 'Estamos abiertos de lunes a viernes de 6:00 a 22:00, sábados de 7:00 a 20:00 y domingos de 8:00 a 18:00.'
    },
    {
      keywords: ['precio', 'costo', 'plan', 'mensualidad', 'tarifa', 'cuesta', 'planes'],
      response: 'Contamos con tres planes principales:\n• Básico: $500 MXN al mes.\n• Premium: $800 MXN al mes con entrenamiento personalizado y acceso a parkour.\n• Anual: $7,000 MXN con 20% de descuento y acceso VIP.'
    },
    {
      keywords: ['promoción', 'promocion', 'descuento', 'oferta'],
      response: 'Este mes tenemos 50% de descuento en tu primera mensualidad si te inscribes ahora. ¡Aprovecha!'
    },
    {
      keywords: ['membresia', 'membresía', 'incluye', 'beneficio'],
      response: 'Todas las membresías incluyen acceso ilimitado al gimnasio, clases grupales según tu plan, evaluación inicial y descuentos en eventos y talleres.'
    },
    {
      keywords: ['clase', 'prueba', 'agendar', 'reservar', 'reserva'],
      response: 'Puedes reservar desde el formulario de la sección Reservas eligiendo fecha, horario y tipo de clase. También ofrecemos una clase de prueba gratuita en tu primera visita.'
    },
    {
      keywords: ['ubicacion', 'ubicación', 'direccion', 'dirección', 'donde', 'mapa'],
      response: 'Nos encontramos en Ciudad de México. Puedes ver la ubicación exacta en la sección de Contacto con el mapa interactivo.'
    },
    {
      keywords: ['contacto', 'contactarme', 'telefono', 'teléfono', 'llamar', 'correo', 'email', 'whatsapp'],
      response: 'Puedes escribirnos a info@gymserra.com, llamarnos al +52 55 1234 5678 o escribirnos por WhatsApp con el botón flotante verde.'
    },
    {
      keywords: ['nivel', 'principiante', 'intermedio', 'avanzado', 'edad'],
      response: 'Tenemos grupos y entrenamientos para todas las edades desde los 8 años y niveles principiante, intermedio y avanzado. Ajustamos la progresión para que avances seguro.'
    },
    {
      keywords: ['entrenador', 'coach', 'instructor', 'equipo'],
      response: 'Nuestros entrenadores son expertos certificados en parkour, gimnasia y fuerza. Conócelos en la sección Entrenadores donde verás su especialidad.'
    },
    {
      keywords: ['pago', 'pagos', 'factura', 'facturación', 'metodo', 'método', 'formadepago', 'factura'],
      response: 'Aceptamos efectivo, tarjeta de crédito/débito y transferencias. También emitimos factura; comparte tus datos fiscales durante los primeros 5 días del mes.'
    },
    {
      keywords: ['cancelar', 'pausar', 'pausa', 'baja', 'reembolso'],
      response: 'Puedes pausar tu membresía hasta 30 días al año o cancelar avisando con 48 horas. Los reembolsos se revisan caso por caso, contáctanos si necesitas apoyo.'
    },
    {
      keywords: ['gracias', 'grac', 'agradecido'],
      response: '¡Con gusto! Si necesitas algo más, aquí estaré.'
    },
    {
      keywords: ['adios', 'adiós', 'hasta luego', 'nos vemos'],
      response: '¡Hasta pronto! Cuando quieras volver, estaré listo para ayudarte.'
    }
  ];

  const defaultResponses = [
    'Aún no tengo información sobre eso, pero puedo conectarte con nuestro equipo en info@gymserra.com.',
    'No tengo ese dato actualizado. Si gustas, comparte tus datos en el formulario de contacto y te respondemos a la brevedad.',
    'Puedo ayudarte con horarios, planes, reservas y más. Si necesitas algo distinto, deja tu mensaje en la sección Contacto.'
  ];

  function updateAudioToggle() {
    if (!audioToggle) return;
    audioToggle.classList.toggle('active', voiceEnabled);
    audioToggle.setAttribute('aria-pressed', String(voiceEnabled));
    audioToggle.setAttribute('aria-label', voiceEnabled ? 'Desactivar voz del asistente' : 'Activar voz del asistente');
    audioToggle.title = voiceEnabled ? 'Voz activada' : 'Voz desactivada';
  }

  function speakText(text) {
    if (!speechSupported || !voiceEnabled) return;
    if (!text) return;
    const sanitized = String(text).replace(/\s+/g, ' ').trim();
    if (!sanitized) return;
    try {
      window.speechSynthesis.cancel();
      const utterance = new SpeechSynthesisUtterance(sanitized);
      utterance.lang = 'es-MX';
      utterance.rate = 1;
      utterance.pitch = 1;
      window.speechSynthesis.speak(utterance);
    } catch (error) {
      console.error('Error al reproducir voz del asistente:', error);
    }
  }

  function normalizeText(text) {
    return text
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '');
  }

  function setWidgetState(open) {
    isOpen = open;
    widget.classList.toggle('active', open);
    toggle.setAttribute('aria-expanded', String(open));
    widget.setAttribute('aria-modal', String(open));
    if (open) {
      setTimeout(() => input.focus(), 200);
      if (!hasGreeted) {
        hasGreeted = true;
        appendMessage('¡Hola! Soy Gerard, tu asistente virtual de Gym Serra. Puedo ayudarte con horarios, planes, reservas y más. ¿Qué te gustaría saber?', 'bot');
      }
    } else {
      input.blur();
      if (speechSupported) {
        window.speechSynthesis.cancel();
      }
    }
  }

  function appendMessage(text, sender) {
    const bubble = document.createElement('div');
    bubble.classList.add('chatbot-message', sender);
    const segments = String(text).split('\n');
    segments.forEach(segment => {
      const paragraph = document.createElement('p');
      paragraph.textContent = segment.trim();
      bubble.appendChild(paragraph);
    });
    messagesContainer.appendChild(bubble);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
    if (sender === 'bot') {
      speakText(text);
    }
  }

  function showTyping(show) {
    if (!typingIndicator) return;
    typingIndicator.classList.toggle('active', show);
    typingIndicator.setAttribute('aria-hidden', String(!show));
  }

  function getBotResponse(message) {
    const normalized = normalizeText(message);
    const matches = knowledgeBase.filter(entry =>
      entry.keywords.some(keyword => normalized.includes(keyword))
    );

    if (!matches.length) {
      return defaultResponses[Math.floor(Math.random() * defaultResponses.length)];
    }

    // Evitar respuestas repetidas
    const uniqueResponses = [];
    matches.forEach(match => {
      if (!uniqueResponses.includes(match.response)) {
        uniqueResponses.push(match.response);
      }
    });

    return uniqueResponses.slice(0, 2).join('\n\n');
  }

  function sendMessage(message) {
    const trimmed = message.trim();
    if (!trimmed) return;
    if (!isOpen) {
      setWidgetState(true);
    }
    if (speechSupported) {
      window.speechSynthesis.cancel();
    }
    appendMessage(trimmed, 'user');
    input.value = '';
    showTyping(true);

    if (pendingResponse) {
      clearTimeout(pendingResponse);
    }

    pendingResponse = setTimeout(() => {
      const response = getBotResponse(trimmed);
      showTyping(false);
      appendMessage(response, 'bot');
      pendingResponse = undefined;
    }, Math.min(2800, 900 + trimmed.length * 25));
  }

  toggle.addEventListener('click', () => {
    setWidgetState(!isOpen);
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', () => setWidgetState(false));
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    sendMessage(input.value);
  });

  input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      sendMessage(input.value);
    }
  });

  if (suggestionBox) {
    suggestionBox.addEventListener('click', (event) => {
      const button = event.target.closest('.chatbot-suggestion');
      if (!button) return;
      const question = button.getAttribute('data-question');
      if (question) {
        sendMessage(question);
      }
    });
  }

  if (audioToggle) {
    if (!speechSupported) {
      voiceEnabled = false;
      audioToggle.disabled = true;
      audioToggle.setAttribute('aria-pressed', 'false');
      audioToggle.setAttribute('aria-label', 'Voz no soportada en este navegador');
      audioToggle.title = 'Voz no soportada';
    } else {
      updateAudioToggle();
      audioToggle.addEventListener('click', () => {
        voiceEnabled = !voiceEnabled;
        if (!voiceEnabled) {
          window.speechSynthesis.cancel();
        }
        updateAudioToggle();
      });
    }
  }

  document.addEventListener('click', (event) => {
    if (!isOpen) return;
    if (
      !widget.contains(event.target) &&
      event.target !== toggle
    ) {
      setWidgetState(false);
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && isOpen) {
      setWidgetState(false);
    }
  });

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      if (speechSupported) {
        window.speechSynthesis.cancel();
      }
    }
  });
}


// Cargar estado del usuario y mostrar en navbar
function loadUserStatus() {
  console.log('=== loadUserStatus INICIADO ===');
  
  const userAuthArea = document.getElementById('user-auth-area');
  const mobileAuthLinks = document.getElementById('mobile-auth-links');
  
  console.log('userAuthArea:', userAuthArea);
  console.log('mobileAuthLinks:', mobileAuthLinks);
  
  if (!userAuthArea) {
    console.error('ERROR: user-auth-area no encontrado');
    return;
  }
  
  console.log('Haciendo fetch a user_status.php...');
  fetch('user_status.php')
    .then(response => {
      if (!response.ok) {
        throw new Error('Error en la respuesta del servidor');
      }
      return response.json();
    })
    .then(data => {
      console.log('Datos recibidos de user_status.php:', data);
      
      // Verificar si el usuario está logueado
      if (data.loggedIn && data.user) {
        console.log('Usuario logueado detectado');
        
        // Usuario logueado: mostrar bloque de perfil + cerrar sesión
        const userIcon = `
          <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
          </svg>
        `;
        
        const nombreDisplay = data.user.nombreCompleto && data.user.nombreCompleto.length > 20 
          ? data.user.nombreCompleto.substring(0, 18) + '...' 
          : (data.user.nombreCompleto || 'Usuario');

        const adminLink = data.user.isAdmin ? `
          <a href="panel_admin.php" class="px-3 py-2 text-base font-semibold text-purple-600 hover:text-purple-700 hover:bg-purple-50 rounded-lg transition-colors whitespace-nowrap">
            <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            Admin
          </a>
        ` : '';
        
        userAuthArea.innerHTML = `
          <div class="flex items-center gap-3">
            <a href="perfil.php" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 transition-colors group">
              <div class="flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 text-blue-600">
                ${userIcon}
              </div>
              <span class="text-base font-semibold text-gray-800 group-hover:text-blue-600 whitespace-nowrap">${nombreDisplay}</span>
            </a>
            ${adminLink}
            <a href="logout.php" class="px-3 py-2 text-base font-semibold text-red-600 hover:text-red-700 whitespace-nowrap">Salir</a>
          </div>
        `;
        
        if (mobileAuthLinks) {
          const mobileAdminLink = data.user.isAdmin ? `
            <a href="panel_admin.php" class="nav-link flex items-center space-x-2 text-purple-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
              <span>Panel Admin</span>
            </a>
          ` : '';
          mobileAuthLinks.innerHTML = `
            <a href="perfil.php" class="nav-link flex items-center space-x-2">
              ${userIcon}
              <span>Mi Perfil</span>
            </a>
            ${mobileAdminLink}
            <a href="logout.php" class="nav-link text-red-600">Cerrar sesión</a>
          `;
        }
      } else {
        userAuthArea.innerHTML = `
          <div class="flex items-center gap-2 md:gap-3">
            <a href="login.php" class="px-4 md:px-5 py-2 text-base font-semibold text-gray-700 hover:text-blue-600 transition-colors whitespace-nowrap">Iniciar sesión</a>
            <a href="register.php" class="px-4 md:px-5 py-2 text-base font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-700 transition-colors whitespace-nowrap">Registrarse</a>
          </div>
        `;
        
        if (mobileAuthLinks) {
          mobileAuthLinks.innerHTML = `
            <a href="login.php" class="nav-link">Iniciar sesión</a>
            <a href="register.php" class="nav-link">Registrarse</a>
          `;
        }
      }
    })
    .catch(error => {
      console.error('Error al cargar estado del usuario:', error);
      console.error('Detalles del error:', error.message);
      userAuthArea.innerHTML = `
        <div class="flex items-center gap-2 md:gap-3">
          <a href="login.php" class="px-3 md:px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors whitespace-nowrap">Iniciar sesión</a>
          <a href="register.php" class="px-3 md:px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 transition-colors whitespace-nowrap">Registrarse</a>
        </div>
      `;
    });
}

// Función para verificar y cargar estado del usuario
function initUserStatus() {
  console.log('initUserStatus ejecutándose...');
  
  // Verificar que los elementos existan
  const userAuthArea = document.getElementById('user-auth-area');
  
  console.log('userAuthArea encontrado:', !!userAuthArea);
  
  if (!userAuthArea) {
    console.warn('userAuthArea no encontrado, reintentando...');
    setTimeout(initUserStatus, 200);
    return;
  }
  
  console.log('Cargando estado del usuario...');
  loadUserStatus();
}

// Ejecutar inmediatamente si el DOM ya está listo
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    console.log('DOMContentLoaded - Inicializando estado del usuario');
    initUserStatus();
  });
} else {
  // DOM ya está listo
  console.log('DOM ya está listo - Inicializando estado del usuario inmediatamente');
  initUserStatus();
}

// También ejecutar cuando la ventana se carga completamente
window.addEventListener('load', () => {
  console.log('Window load - Verificando estado del usuario');
  setTimeout(() => {
    initUserStatus();
  }, 100);
});

// Ejecutar también después de un delay adicional para asegurar
setTimeout(() => {
  console.log('Timeout adicional - Verificando estado del usuario');
  initUserStatus();
}, 500);
