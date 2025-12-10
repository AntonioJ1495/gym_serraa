// Sistema de Traducción Gym Serra
// Español e Inglés

const translations = {
  es: {
    // Navegación
    nav: {
      inicio: "Inicio",
      nosotros: "Nosotros",
      servicios: "Servicios",
      precios: "Precios",
      entrenadores: "Entrenadores",
      testimonios: "Testimonios",
      galeria: "Galería",
      tienda: "Tienda",
      contacto: "Contacto"
    },
    // Hero/Carrusel
    hero: {
      welcome: "Bienvenido a Gym Serra",
      welcomeDesc: "Donde la disciplina, la fuerza y la superación se encuentran.",
      conocenos: "Conócenos",
      entrenaMejores: "Entrena con los Mejores",
      entrenaDesc: "Clases de parkour y gimnasia de alto nivel.",
      verServicios: "Ver Servicios",
      uneteHoy: "Únete Hoy",
      uneteDesc: "Membresías flexibles para todos.",
      verPlanes: "Ver Planes"
    },
    // Nosotros
    about: {
      titulo: "Nosotros",
      subtitulo: "Conoce nuestra misión y las instalaciones de primer nivel",
      vision: "Nuestra Visión",
      visionDesc: "Ser el gimnasio líder en México en la formación de atletas de alto rendimiento y en la promoción del bienestar físico y mental.",
      instalaciones: "Instalaciones",
      instalacionesDesc: "Contamos con áreas de entrenamiento de fuerza, cardio, gimnasia y parkour, además de espacios abiertos y zonas de recuperación.",
      logros: "Nuestros Logros",
      miembrosActivos: "Miembros Activos",
      entrenadoresExpertos: "Entrenadores Expertos",
      anosExperiencia: "Años de Experiencia"
    },
    // Servicios
    services: {
      titulo: "Servicios",
      subtitulo: "Todo lo que necesitas para alcanzar tus metas fitness",
      horarios: "Horarios",
      horariosDesc: "Lunes a Viernes: 6 AM - 10 PM<br>Sábado: 7 AM - 8 PM<br>Domingo: 8 AM - 6 PM",
      membresias: "Membresías",
      membresiasDesc: "Mensual, trimestral y anual. Promociones especiales en temporadas y para estudiantes.",
      verDetalles: "Ver Detalles",
      clases: "Clases y Disponibilidad",
      clasesDesc: "Entrenamiento personalizado, clases grupales, parkour y gimnasia con entrenadores expertos.",
      reservarClase: "Reservar Clase",
      horariosClases: "Horarios de Clases",
      horariosClasesDesc: "Selecciona un día para ver horarios y disponibilidad.",
      lunes: "Lunes",
      martes: "Martes",
      miercoles: "Miércoles",
      jueves: "Jueves",
      viernes: "Viernes",
      sabado: "Sábado",
      domingo: "Domingo",
      disponible: "Disponible",
      completo: "Completo",
      pocosLugares: "Pocos lugares",
      entrenamientoFuncional: "Entrenamiento Funcional",
      parkourPrincipiantes: "Parkour Principiantes",
      gimnasiaAvanzada: "Gimnasia Avanzada",
      parkourAvanzado: "Parkour Avanzado",
      entrenamientoFuerza: "Entrenamiento de Fuerza",
      gimnasiaPrincipiantes: "Gimnasia Principiantes",
      yogaFitness: "Yoga Fitness",
      gimnasiaIntermedia: "Gimnasia Intermedia",
      parkourIntermedio: "Parkour Intermedio",
      movilidadCore: "Movilidad y Core",
      gimnasiaBasica: "Gimnasia Básica",
      fuerzaPotencia: "Fuerza y Potencia",
      parkourFamiliar: "Parkour Familiar",
      circuitoFuerza: "Circuito de Fuerza",
      gimnasiaRecreativa: "Gimnasia Recreativa",
      movilidadEstiramientos: "Movilidad y Estiramientos",
      gimnasiaFamilia: "Gimnasia en Familia"
    },
    // Precios
    pricing: {
      titulo: "Precios y Planes",
      subtitulo: "Transforma tu cuerpo y mente con nuestros programas especializados",
      basico: "Básico",
      basicoDesc: "Acceso ilimitado, clases grupales y zona de cardio.",
      premium: "Premium",
      premiumDesc: "Todo en Básico, entrenamiento personalizado y acceso a parkour.",
      popular: "POPULAR",
      anual: "Anual",
      anualDesc: "Todo en Premium, descuento 20% y acceso VIP.",
      suscribirse: "Suscribirse",
      agendaPrueba: "¡Agenda una clase de prueba GRATIS!",
      agendaDesc: "Para suscribirte, contacta vía formulario o WhatsApp. Integración con Stripe próximamente."
    },
    // Entrenadores
    trainers: {
      titulo: "Nuestros Entrenadores",
      subtitulo: "Profesionales certificados comprometidos con tu éxito",
      especialistaParkour: "Especialista en Parkour",
      gimnasiaArtistica: "Gimnasia Artística",
      fuerzaCondicionamiento: "Fuerza y Condicionamiento",
      anosExperiencia: "años de experiencia",
      campeonaNacional: "Campeona nacional",
      expertoCertificado: "Experto certificado"
    },
    // Testimonios
    testimonials: {
      titulo: "Testimonios",
      subtitulo: "Lo que dicen nuestros miembros sobre su experiencia"
    },
    // Galería
    gallery: {
      titulo: "Galería",
      todas: "Todas",
      parkour: "Parkour",
      gimnasia: "Gimnasia",
      entrenamiento: "Entrenamiento"
    },
    // Blog/Noticias
    blog: {
      titulo: "Blog y Noticias",
      subtitulo: "Artículos, tips y novedades sobre Parkour, Gimnasia y entrenamiento en Gym Serra.",
      todo: "Todo",
      anuncios: "Anuncios",
      buscar: "Buscar artículos (ej. fuerza, movilidad, eventos)",
      verMas: "Ver más artículos"
    },
    // FAQs
    faqs: {
      titulo: "Preguntas Frecuentes",
      subtitulo: "Resolvemos tus dudas más comunes",
      horarios: "¿Cuáles son los horarios?",
      horariosResp: "Lunes a Viernes: 6 AM - 10 PM, Sábado: 7 AM - 8 PM, Domingo: 8 AM - 6 PM.",
      clasesPrincipiantes: "¿Ofrecen clases para principiantes?",
      clasesPrincipiantesResp: "Sí, tenemos clases adaptadas para todos los niveles.",
      comoInscribirse: "¿Cómo me inscribo?",
      comoInscribirseResp: "A través del formulario de contacto o visitándonos en persona.",
      membresias: "Membresías",
      queIncluye: "¿Qué incluye cada plan de membresía?",
      queIncluyeResp: "Acceso ilimitado al gimnasio.\n• Clases grupales (según plan).\n• Sesión de evaluación inicial y plan personalizado.\n• Descuentos en eventos y talleres.",
      periodoPrueba: "¿Tienen periodo de prueba?",
      periodoPruebaResp: "Sí, ofrecemos una clase de prueba gratuita en la primera visita. Agenda desde la sección de",
      clasesHorarios: "Clases y Horarios",
      edadesNiveles: "¿Para qué edades y niveles son las clases?",
      edadesNivelesResp: "Tenemos grupos desde niños (8+) hasta adultos. Los niveles se clasifican en principiante, intermedio y avanzado.",
      reservarCupo: "¿Cómo reservo un cupo?",
      reservarCupoResp: "Reserva desde la sección de",
      cambiarHorario: "¿Puedo cambiar mi horario?",
      cambiarHorarioResp: "Sí, puedes solicitar cambio con 24 horas de anticipación según disponibilidad.",
      instalacionesSeguridad: "Instalaciones y Seguridad",
      queEquipo: "¿Con qué equipo cuentan?",
      queEquipoResp: "Contamos con barras, colchonetas profesionales, cajones de salto, zonas de fuerza y área de movilidad.",
      medidasSeguridad: "¿Qué medidas de seguridad aplican?",
      medidasSeguridadResp: "Calentamiento guiado obligatorio.\n• Progresiones seguras por nivel.\n• Entrenadores certificados presentes en cada sesión.\n• Protocolos de limpieza y desinfección diarios.",
      pagosFacturacion: "Pagos y Facturación",
      metodosPago: "¿Qué métodos de pago aceptan?",
      metodosPagoResp: "Efectivo, tarjeta de crédito/débito y transferencias. Próximamente pagos en línea con Stripe.",
      emitenFacturas: "¿Emiten facturas?",
      emitenFacturasResp: "Sí, podemos emitir factura. Compártenos tus datos fiscales dentro de los primeros 5 días del mes.",
      politicaReembolsos: "¿Cuál es la política de reembolsos?",
      politicaReembolsosResp: "Los reembolsos se analizan caso por caso. Si no puedes continuar por razones médicas o logísticas, contáctanos y buscamos una solución."
    },
    // Contacto
    contact: {
      titulo: "Contacto",
      nombre: "Nombre",
      correo: "Correo",
      mensaje: "Escribe tu mensaje o solicitud",
      enviar: "Enviar",
      mensajeEnviado: "¡Mensaje enviado!",
      reservas: "Reservas",
      cuposLimitados: "Cupos limitados",
      primeraClaseGratis: "Primera clase gratis",
      reservaClase: "Reserva tu clase",
      reservaDesc: "Elige fecha y horario, y asegura tu lugar en Parkour, Gimnasia o Entrenamiento Personal.",
      tiempoEstimado: "Tiempo estimado: 30 segundos",
      nombreCompleto: "Nombre completo",
      telefono: "Teléfono",
      correoOpcional: "Correo (opcional)",
      tipoClase: "Tipo de clase",
      seleccionaOpcion: "Selecciona una opción",
      nivel: "Nivel",
      seleccionaNivel: "Selecciona tu nivel",
      principiante: "Principiante",
      intermedio: "Intermedio",
      avanzado: "Avanzado",
      fecha: "Fecha",
      horario: "Horario",
      seleccionaHorario: "Selecciona un horario",
      altaDisponibilidad: "Alta disponibilidad",
      confirmacionReserva: "Confirmaremos tu reserva por WhatsApp o correo. Cancelación sin costo hasta 24h antes.",
      reservarAhora: "Reservar ahora",
      reservaRegistrada: "¡Reserva registrada! Te contactaremos para confirmar tu lugar."
    },
    // Chatbot
    chatbot: {
      resuelveDudas: "Resuelve tus dudas en segundos",
      cerrarAsistente: "Cerrar asistente",
      escribeMensaje: "Escribe tu mensaje",
      escribePregunta: "Escribe tu pregunta...",
      enviarMensaje: "Enviar mensaje",
      desactivarVoz: "Desactivar voz del asistente",
      activarVoz: "Activar voz del asistente"
    },
    // Footer
    footer: {
      navegacion: "Navegación",
      contacto: "Contacto",
      siguenos: "Síguenos",
      derechos: "Todos los derechos reservados."
    },
    // Popup
    popup: {
      ofertaEspecial: "¡OFERTA ESPECIAL!",
      ofertaDesc: "50% de descuento en tu primera mensualidad si te inscribes este mes.",
      verPlanes: "Ver Planes"
    },
    // Redes sociales
    social: {
      siguenos: "Síguenos en Redes"
    },
    // Idioma
    language: {
      es: "ES",
      en: "EN",
      esEn: "Español / English"
    }
  },
  en: {
    // Navigation
    nav: {
      inicio: "Home",
      nosotros: "About Us",
      servicios: "Services",
      precios: "Pricing",
      entrenadores: "Trainers",
      testimonios: "Testimonials",
      galeria: "Gallery",
      tienda: "Shop",
      contacto: "Contact"
    },
    // Hero/Carousel
    hero: {
      welcome: "Welcome to Gym Serra",
      welcomeDesc: "Where discipline, strength and self-improvement meet.",
      conocenos: "Get to Know Us",
      entrenaMejores: "Train with the Best",
      entrenaDesc: "High-level parkour and gymnastics classes.",
      verServicios: "View Services",
      uneteHoy: "Join Today",
      uneteDesc: "Flexible memberships for everyone.",
      verPlanes: "View Plans"
    },
    // About
    about: {
      titulo: "About Us",
      subtitulo: "Learn about our mission and first-class facilities",
      vision: "Our Vision",
      visionDesc: "To be Mexico's leading gym in training high-performance athletes and promoting physical and mental well-being.",
      instalaciones: "Facilities",
      instalacionesDesc: "We have strength training, cardio, gymnastics and parkour areas, plus open spaces and recovery zones.",
      logros: "Our Achievements",
      miembrosActivos: "Active Members",
      entrenadoresExpertos: "Expert Trainers",
      anosExperiencia: "Years of Experience"
    },
    // Services
    services: {
      titulo: "Services",
      subtitulo: "Everything you need to reach your fitness goals",
      horarios: "Hours",
      horariosDesc: "Monday to Friday: 6 AM - 10 PM<br>Saturday: 7 AM - 8 PM<br>Sunday: 8 AM - 6 PM",
      membresias: "Memberships",
      membresiasDesc: "Monthly, quarterly and annual. Special promotions during seasons and for students.",
      verDetalles: "View Details",
      clases: "Classes and Availability",
      clasesDesc: "Personalized training, group classes, parkour and gymnastics with expert trainers.",
      reservarClase: "Book a Class",
      horariosClases: "Class Schedules",
      horariosClasesDesc: "Select a day to view schedules and availability.",
      lunes: "Monday",
      martes: "Tuesday",
      miercoles: "Wednesday",
      jueves: "Thursday",
      viernes: "Friday",
      sabado: "Saturday",
      domingo: "Sunday",
      disponible: "Available",
      completo: "Full",
      pocosLugares: "Few spots",
      entrenamientoFuncional: "Functional Training",
      parkourPrincipiantes: "Parkour Beginners",
      gimnasiaAvanzada: "Advanced Gymnastics",
      parkourAvanzado: "Advanced Parkour",
      entrenamientoFuerza: "Strength Training",
      gimnasiaPrincipiantes: "Gymnastics Beginners",
      yogaFitness: "Yoga Fitness",
      gimnasiaIntermedia: "Intermediate Gymnastics",
      parkourIntermedio: "Intermediate Parkour",
      movilidadCore: "Mobility and Core",
      gimnasiaBasica: "Basic Gymnastics",
      fuerzaPotencia: "Strength and Power",
      parkourFamiliar: "Family Parkour",
      circuitoFuerza: "Strength Circuit",
      gimnasiaRecreativa: "Recreational Gymnastics",
      movilidadEstiramientos: "Mobility and Stretching",
      gimnasiaFamilia: "Family Gymnastics"
    },
    // Pricing
    pricing: {
      titulo: "Pricing and Plans",
      subtitulo: "Transform your body and mind with our specialized programs",
      basico: "Basic",
      basicoDesc: "Unlimited access, group classes and cardio zone.",
      premium: "Premium",
      premiumDesc: "Everything in Basic, personalized training and parkour access.",
      popular: "POPULAR",
      anual: "Annual",
      anualDesc: "Everything in Premium, 20% discount and VIP access.",
      suscribirse: "Subscribe",
      agendaPrueba: "Book a FREE trial class!",
      agendaDesc: "To subscribe, contact us via form or WhatsApp. Stripe integration coming soon."
    },
    // Trainers
    trainers: {
      titulo: "Our Trainers",
      subtitulo: "Certified professionals committed to your success",
      especialistaParkour: "Parkour Specialist",
      gimnasiaArtistica: "Artistic Gymnastics",
      fuerzaCondicionamiento: "Strength and Conditioning",
      anosExperiencia: "years of experience",
      campeonaNacional: "National champion",
      expertoCertificado: "Certified expert"
    },
    // Testimonials
    testimonials: {
      titulo: "Testimonials",
      subtitulo: "What our members say about their experience"
    },
    // Gallery
    gallery: {
      titulo: "Gallery",
      todas: "All",
      parkour: "Parkour",
      gimnasia: "Gymnastics",
      entrenamiento: "Training"
    },
    // Blog/News
    blog: {
      titulo: "Blog and News",
      subtitulo: "Articles, tips and news about Parkour, Gymnastics and training at Gym Serra.",
      todo: "All",
      anuncios: "Announcements",
      buscar: "Search articles (e.g. strength, mobility, events)",
      verMas: "View more articles"
    },
    // FAQs
    faqs: {
      titulo: "Frequently Asked Questions",
      subtitulo: "We answer your most common questions",
      horarios: "What are the hours?",
      horariosResp: "Monday to Friday: 6 AM - 10 PM, Saturday: 7 AM - 8 PM, Sunday: 8 AM - 6 PM.",
      clasesPrincipiantes: "Do you offer classes for beginners?",
      clasesPrincipiantesResp: "Yes, we have classes adapted for all levels.",
      comoInscribirse: "How do I sign up?",
      comoInscribirseResp: "Through the contact form or by visiting us in person.",
      membresias: "Memberships",
      queIncluye: "What does each membership plan include?",
      queIncluyeResp: "Unlimited gym access.\n• Group classes (according to plan).\n• Initial evaluation session and personalized plan.\n• Discounts on events and workshops.",
      periodoPrueba: "Do you have a trial period?",
      periodoPruebaResp: "Yes, we offer a free trial class on your first visit. Book from the",
      clasesHorarios: "Classes and Schedules",
      edadesNiveles: "What ages and levels are the classes for?",
      edadesNivelesResp: "We have groups from children (8+) to adults. Levels are classified as beginner, intermediate and advanced.",
      reservarCupo: "How do I book a spot?",
      reservarCupoResp: "Book from the",
      cambiarHorario: "Can I change my schedule?",
      cambiarHorarioResp: "Yes, you can request a change with 24 hours notice depending on availability.",
      instalacionesSeguridad: "Facilities and Safety",
      queEquipo: "What equipment do you have?",
      queEquipoResp: "We have bars, professional mats, jump boxes, strength zones and mobility area.",
      medidasSeguridad: "What safety measures do you apply?",
      medidasSeguridadResp: "Mandatory guided warm-up.\n• Safe progressions by level.\n• Certified trainers present in each session.\n• Daily cleaning and disinfection protocols.",
      pagosFacturacion: "Payments and Billing",
      metodosPago: "What payment methods do you accept?",
      metodosPagoResp: "Cash, credit/debit card and transfers. Online payments with Stripe coming soon.",
      emitenFacturas: "Do you issue invoices?",
      emitenFacturasResp: "Yes, we can issue invoices. Share your tax information within the first 5 days of the month.",
      politicaReembolsos: "What is the refund policy?",
      politicaReembolsosResp: "Refunds are reviewed case by case. If you cannot continue for medical or logistical reasons, contact us and we'll find a solution."
    },
    // Contact
    contact: {
      titulo: "Contact",
      nombre: "Name",
      correo: "Email",
      mensaje: "Write your message or request",
      enviar: "Send",
      mensajeEnviado: "Message sent!",
      reservas: "Reservations",
      cuposLimitados: "Limited spots",
      primeraClaseGratis: "First class free",
      reservaClase: "Book your class",
      reservaDesc: "Choose date and time, and secure your spot in Parkour, Gymnastics or Personal Training.",
      tiempoEstimado: "Estimated time: 30 seconds",
      nombreCompleto: "Full name",
      telefono: "Phone",
      correoOpcional: "Email (optional)",
      tipoClase: "Class type",
      seleccionaOpcion: "Select an option",
      nivel: "Level",
      seleccionaNivel: "Select your level",
      principiante: "Beginner",
      intermedio: "Intermediate",
      avanzado: "Advanced",
      fecha: "Date",
      horario: "Schedule",
      seleccionaHorario: "Select a schedule",
      altaDisponibilidad: "High availability",
      confirmacionReserva: "We will confirm your reservation via WhatsApp or email. Free cancellation up to 24h before.",
      reservarAhora: "Book now",
      reservaRegistrada: "Reservation registered! We will contact you to confirm your spot."
    },
    // Chatbot
    chatbot: {
      resuelveDudas: "Resolve your doubts in seconds",
      cerrarAsistente: "Close assistant",
      escribeMensaje: "Write your message",
      escribePregunta: "Write your question...",
      enviarMensaje: "Send message",
      desactivarVoz: "Deactivate assistant voice",
      activarVoz: "Activate assistant voice"
    },
    // Footer
    footer: {
      navegacion: "Navigation",
      contacto: "Contact",
      siguenos: "Follow Us",
      derechos: "All rights reserved."
    },
    // Popup
    popup: {
      ofertaEspecial: "SPECIAL OFFER!",
      ofertaDesc: "50% discount on your first month if you sign up this month.",
      verPlanes: "View Plans"
    },
    // Social
    social: {
      siguenos: "Follow Us on Social Media"
    },
    // Language
    language: {
      es: "ES",
      en: "EN",
      esEn: "Español / English"
    }
  }
};

// Función para obtener el idioma actual
function getCurrentLanguage() {
  return localStorage.getItem('gymserra-language') || 'es';
}

// Función para establecer el idioma
function setLanguage(lang) {
  localStorage.setItem('gymserra-language', lang);
  document.documentElement.lang = lang;
  applyTranslations(lang);
}

// Función para aplicar traducciones
function applyTranslations(lang) {
  const t = translations[lang];
  if (!t) return;

  // Actualizar atributo lang del HTML
  document.documentElement.lang = lang;

  // Navegación
  document.querySelectorAll('[data-translate="nav.inicio"]').forEach(el => el.textContent = t.nav.inicio);
  document.querySelectorAll('[data-translate="nav.nosotros"]').forEach(el => el.textContent = t.nav.nosotros);
  document.querySelectorAll('[data-translate="nav.servicios"]').forEach(el => el.textContent = t.nav.servicios);
  document.querySelectorAll('[data-translate="nav.precios"]').forEach(el => el.textContent = t.nav.precios);
  document.querySelectorAll('[data-translate="nav.entrenadores"]').forEach(el => el.textContent = t.nav.entrenadores);
  document.querySelectorAll('[data-translate="nav.testimonios"]').forEach(el => el.textContent = t.nav.testimonios);
  document.querySelectorAll('[data-translate="nav.galeria"]').forEach(el => el.textContent = t.nav.galeria);
  document.querySelectorAll('[data-translate="nav.tienda"]').forEach(el => el.textContent = t.nav.tienda);
  document.querySelectorAll('[data-translate="nav.contacto"]').forEach(el => el.textContent = t.nav.contacto);

  // Hero
  document.querySelectorAll('[data-translate="hero.welcome"]').forEach(el => el.textContent = t.hero.welcome);
  document.querySelectorAll('[data-translate="hero.welcomeDesc"]').forEach(el => el.textContent = t.hero.welcomeDesc);
  document.querySelectorAll('[data-translate="hero.conocenos"]').forEach(el => el.textContent = t.hero.conocenos);
  document.querySelectorAll('[data-translate="hero.entrenaMejores"]').forEach(el => el.textContent = t.hero.entrenaMejores);
  document.querySelectorAll('[data-translate="hero.entrenaDesc"]').forEach(el => el.textContent = t.hero.entrenaDesc);
  document.querySelectorAll('[data-translate="hero.verServicios"]').forEach(el => el.textContent = t.hero.verServicios);
  document.querySelectorAll('[data-translate="hero.uneteHoy"]').forEach(el => el.textContent = t.hero.uneteHoy);
  document.querySelectorAll('[data-translate="hero.uneteDesc"]').forEach(el => el.textContent = t.hero.uneteDesc);
  document.querySelectorAll('[data-translate="hero.verPlanes"]').forEach(el => el.textContent = t.hero.verPlanes);

  // Nosotros
  document.querySelectorAll('[data-translate="about.titulo"]').forEach(el => el.textContent = t.about.titulo);
  document.querySelectorAll('[data-translate="about.subtitulo"]').forEach(el => el.textContent = t.about.subtitulo);
  document.querySelectorAll('[data-translate="about.vision"]').forEach(el => el.textContent = t.about.vision);
  document.querySelectorAll('[data-translate="about.visionDesc"]').forEach(el => el.textContent = t.about.visionDesc);
  document.querySelectorAll('[data-translate="about.instalaciones"]').forEach(el => el.textContent = t.about.instalaciones);
  document.querySelectorAll('[data-translate="about.instalacionesDesc"]').forEach(el => el.textContent = t.about.instalacionesDesc);
  document.querySelectorAll('[data-translate="about.logros"]').forEach(el => el.textContent = t.about.logros);
  document.querySelectorAll('[data-translate="about.miembrosActivos"]').forEach(el => el.textContent = t.about.miembrosActivos);
  document.querySelectorAll('[data-translate="about.entrenadoresExpertos"]').forEach(el => el.textContent = t.about.entrenadoresExpertos);
  document.querySelectorAll('[data-translate="about.anosExperiencia"]').forEach(el => el.textContent = t.about.anosExperiencia);

  // Servicios
  document.querySelectorAll('[data-translate="services.titulo"]').forEach(el => el.textContent = t.services.titulo);
  document.querySelectorAll('[data-translate="services.subtitulo"]').forEach(el => el.textContent = t.services.subtitulo);
  document.querySelectorAll('[data-translate="services.horarios"]').forEach(el => el.textContent = t.services.horarios);
  document.querySelectorAll('[data-translate="services.horariosDesc"]').forEach(el => el.innerHTML = t.services.horariosDesc);
  document.querySelectorAll('[data-translate="services.membresias"]').forEach(el => el.textContent = t.services.membresias);
  document.querySelectorAll('[data-translate="services.membresiasDesc"]').forEach(el => el.textContent = t.services.membresiasDesc);
  document.querySelectorAll('[data-translate="services.verDetalles"]').forEach(el => el.textContent = t.services.verDetalles);
  document.querySelectorAll('[data-translate="services.clases"]').forEach(el => el.textContent = t.services.clases);
  document.querySelectorAll('[data-translate="services.clasesDesc"]').forEach(el => el.textContent = t.services.clasesDesc);
  document.querySelectorAll('[data-translate="services.reservarClase"]').forEach(el => el.textContent = t.services.reservarClase);
  document.querySelectorAll('[data-translate="services.horariosClases"]').forEach(el => el.textContent = t.services.horariosClases);
  document.querySelectorAll('[data-translate="services.horariosClasesDesc"]').forEach(el => el.textContent = t.services.horariosClasesDesc);
  document.querySelectorAll('[data-translate="services.lunes"]').forEach(el => el.textContent = t.services.lunes);
  document.querySelectorAll('[data-translate="services.martes"]').forEach(el => el.textContent = t.services.martes);
  document.querySelectorAll('[data-translate="services.miercoles"]').forEach(el => el.textContent = t.services.miercoles);
  document.querySelectorAll('[data-translate="services.jueves"]').forEach(el => el.textContent = t.services.jueves);
  document.querySelectorAll('[data-translate="services.viernes"]').forEach(el => el.textContent = t.services.viernes);
  document.querySelectorAll('[data-translate="services.sabado"]').forEach(el => el.textContent = t.services.sabado);
  document.querySelectorAll('[data-translate="services.domingo"]').forEach(el => el.textContent = t.services.domingo);
  document.querySelectorAll('[data-translate="services.disponible"]').forEach(el => el.textContent = t.services.disponible);
  document.querySelectorAll('[data-translate="services.completo"]').forEach(el => el.textContent = t.services.completo);
  document.querySelectorAll('[data-translate="services.pocosLugares"]').forEach(el => el.textContent = t.services.pocosLugares);

  // Precios
  document.querySelectorAll('[data-translate="pricing.titulo"]').forEach(el => el.textContent = t.pricing.titulo);
  document.querySelectorAll('[data-translate="pricing.subtitulo"]').forEach(el => el.textContent = t.pricing.subtitulo);
  document.querySelectorAll('[data-translate="pricing.basico"]').forEach(el => el.textContent = t.pricing.basico);
  document.querySelectorAll('[data-translate="pricing.basicoDesc"]').forEach(el => el.textContent = t.pricing.basicoDesc);
  document.querySelectorAll('[data-translate="pricing.premium"]').forEach(el => el.textContent = t.pricing.premium);
  document.querySelectorAll('[data-translate="pricing.premiumDesc"]').forEach(el => el.textContent = t.pricing.premiumDesc);
  document.querySelectorAll('[data-translate="pricing.popular"]').forEach(el => el.textContent = t.pricing.popular);
  document.querySelectorAll('[data-translate="pricing.anual"]').forEach(el => el.textContent = t.pricing.anual);
  document.querySelectorAll('[data-translate="pricing.anualDesc"]').forEach(el => el.textContent = t.pricing.anualDesc);
  document.querySelectorAll('[data-translate="pricing.suscribirse"]').forEach(el => el.textContent = t.pricing.suscribirse);
  document.querySelectorAll('[data-translate="pricing.agendaPrueba"]').forEach(el => el.textContent = t.pricing.agendaPrueba);
  document.querySelectorAll('[data-translate="pricing.agendaDesc"]').forEach(el => el.textContent = t.pricing.agendaDesc);

  // Entrenadores
  document.querySelectorAll('[data-translate="trainers.titulo"]').forEach(el => el.textContent = t.trainers.titulo);
  document.querySelectorAll('[data-translate="trainers.subtitulo"]').forEach(el => el.textContent = t.trainers.subtitulo);

  // Testimonios
  document.querySelectorAll('[data-translate="testimonials.titulo"]').forEach(el => el.textContent = t.testimonials.titulo);
  document.querySelectorAll('[data-translate="testimonials.subtitulo"]').forEach(el => el.textContent = t.testimonials.subtitulo);

  // Galería
  document.querySelectorAll('[data-translate="gallery.titulo"]').forEach(el => el.textContent = t.gallery.titulo);
  document.querySelectorAll('[data-translate="gallery.todas"]').forEach(el => el.textContent = t.gallery.todas);
  document.querySelectorAll('[data-translate="gallery.parkour"]').forEach(el => el.textContent = t.gallery.parkour);
  document.querySelectorAll('[data-translate="gallery.gimnasia"]').forEach(el => el.textContent = t.gallery.gimnasia);
  document.querySelectorAll('[data-translate="gallery.entrenamiento"]').forEach(el => el.textContent = t.gallery.entrenamiento);

  // Blog
  document.querySelectorAll('[data-translate="blog.titulo"]').forEach(el => el.textContent = t.blog.titulo);
  document.querySelectorAll('[data-translate="blog.subtitulo"]').forEach(el => el.textContent = t.blog.subtitulo);
  document.querySelectorAll('[data-translate="blog.todo"]').forEach(el => el.textContent = t.blog.todo);
  document.querySelectorAll('[data-translate="blog.anuncios"]').forEach(el => el.textContent = t.blog.anuncios);
  document.querySelectorAll('[data-translate="blog.buscar"]').forEach(el => el.placeholder = t.blog.buscar);
  document.querySelectorAll('[data-translate="blog.verMas"]').forEach(el => el.textContent = t.blog.verMas);

  // Contacto
  document.querySelectorAll('[data-translate="contact.titulo"]').forEach(el => el.textContent = t.contact.titulo);
  document.querySelectorAll('[data-translate="contact.nombre"]').forEach(el => {
    if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') el.placeholder = t.contact.nombre;
    else el.textContent = t.contact.nombre;
  });
  document.querySelectorAll('[data-translate="contact.correo"]').forEach(el => {
    if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') el.placeholder = t.contact.correo;
    else el.textContent = t.contact.correo;
  });
  document.querySelectorAll('[data-translate="contact.mensaje"]').forEach(el => {
    if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') el.placeholder = t.contact.mensaje;
    else el.textContent = t.contact.mensaje;
  });
  document.querySelectorAll('[data-translate="contact.enviar"]').forEach(el => el.textContent = t.contact.enviar);
  document.querySelectorAll('[data-translate="contact.reservaClase"]').forEach(el => el.textContent = t.contact.reservaClase);
  document.querySelectorAll('[data-translate="contact.reservaDesc"]').forEach(el => el.textContent = t.contact.reservaDesc);
  document.querySelectorAll('[data-translate="contact.nombreCompleto"]').forEach(el => {
    if (el.tagName === 'LABEL') el.textContent = t.contact.nombreCompleto;
    else el.placeholder = t.contact.nombreCompleto;
  });
  document.querySelectorAll('[data-translate="contact.telefono"]').forEach(el => {
    if (el.tagName === 'LABEL') el.textContent = t.contact.telefono;
    else el.placeholder = t.contact.telefono;
  });
  document.querySelectorAll('[data-translate="contact.correoOpcional"]').forEach(el => {
    if (el.tagName === 'LABEL') el.textContent = t.contact.correoOpcional;
    else el.placeholder = t.contact.correoOpcional;
  });
  document.querySelectorAll('[data-translate="contact.tipoClase"]').forEach(el => el.textContent = t.contact.tipoClase);
  document.querySelectorAll('[data-translate="contact.seleccionaOpcion"]').forEach(el => {
    if (el.tagName === 'OPTION') el.textContent = t.contact.seleccionaOpcion;
    else el.textContent = t.contact.seleccionaOpcion;
  });
  document.querySelectorAll('[data-translate="contact.nivel"]').forEach(el => {
    if (el.tagName === 'LABEL') el.textContent = t.contact.nivel;
    else el.textContent = t.contact.nivel;
  });
  document.querySelectorAll('[data-translate="contact.seleccionaNivel"]').forEach(el => {
    if (el.tagName === 'OPTION') el.textContent = t.contact.seleccionaNivel;
    else el.textContent = t.contact.seleccionaNivel;
  });
  document.querySelectorAll('[data-translate="contact.principiante"]').forEach(el => {
    if (el.tagName === 'OPTION') el.textContent = t.contact.principiante;
    else el.textContent = t.contact.principiante;
  });
  document.querySelectorAll('[data-translate="contact.intermedio"]').forEach(el => {
    if (el.tagName === 'OPTION') el.textContent = t.contact.intermedio;
    else el.textContent = t.contact.intermedio;
  });
  document.querySelectorAll('[data-translate="contact.avanzado"]').forEach(el => {
    if (el.tagName === 'OPTION') el.textContent = t.contact.avanzado;
    else el.textContent = t.contact.avanzado;
  });
  document.querySelectorAll('[data-translate="contact.fecha"]').forEach(el => {
    if (el.tagName === 'LABEL') el.textContent = t.contact.fecha;
    else el.textContent = t.contact.fecha;
  });
  document.querySelectorAll('[data-translate="contact.horario"]').forEach(el => {
    if (el.tagName === 'LABEL') el.textContent = t.contact.horario;
    else el.textContent = t.contact.horario;
  });
  document.querySelectorAll('[data-translate="contact.seleccionaHorario"]').forEach(el => {
    if (el.tagName === 'OPTION') el.textContent = t.contact.seleccionaHorario;
    else el.textContent = t.contact.seleccionaHorario;
  });
  document.querySelectorAll('[data-translate="contact.reservarAhora"]').forEach(el => el.textContent = t.contact.reservarAhora);
  document.querySelectorAll('[data-translate="contact.reservaRegistrada"]').forEach(el => el.textContent = t.contact.reservaRegistrada);

  // Chatbot
  document.querySelectorAll('[data-translate="chatbot.resuelveDudas"]').forEach(el => el.textContent = t.chatbot.resuelveDudas);
  document.querySelectorAll('[data-translate="chatbot.escribePregunta"]').forEach(el => el.placeholder = t.chatbot.escribePregunta);

  // Footer
  document.querySelectorAll('[data-translate="footer.navegacion"]').forEach(el => el.textContent = t.footer.navegacion);
  document.querySelectorAll('[data-translate="footer.contacto"]').forEach(el => el.textContent = t.footer.contacto);
  document.querySelectorAll('[data-translate="footer.siguenos"]').forEach(el => el.textContent = t.footer.siguenos);

  // Popup
  document.querySelectorAll('[data-translate="popup.ofertaEspecial"]').forEach(el => el.textContent = t.popup.ofertaEspecial);
  document.querySelectorAll('[data-translate="popup.ofertaDesc"]').forEach(el => el.textContent = t.popup.ofertaDesc);
  document.querySelectorAll('[data-translate="popup.verPlanes"]').forEach(el => el.textContent = t.popup.verPlanes);

  // Social
  document.querySelectorAll('[data-translate="social.siguenos"]').forEach(el => el.textContent = t.social.siguenos);

  // Actualizar texto del botón de idioma
  const langText = document.getElementById('language-text');
  const langTextMobile = document.getElementById('language-text-mobile');
  if (langText) langText.textContent = lang === 'es' ? t.language.en : t.language.es;
  if (langTextMobile) langTextMobile.textContent = t.language.esEn;
}

// Inicializar traducciones al cargar la página
document.addEventListener('DOMContentLoaded', () => {
  const currentLang = getCurrentLanguage();
  setLanguage(currentLang);

  // Event listeners para botones de idioma
  const langToggle = document.getElementById('language-toggle');
  const langToggleMobile = document.getElementById('language-toggle-mobile');

  if (langToggle) {
    langToggle.addEventListener('click', () => {
      const currentLang = getCurrentLanguage();
      const newLang = currentLang === 'es' ? 'en' : 'es';
      setLanguage(newLang);
    });
  }

  if (langToggleMobile) {
    langToggleMobile.addEventListener('click', () => {
      const currentLang = getCurrentLanguage();
      const newLang = currentLang === 'es' ? 'en' : 'es';
      setLanguage(newLang);
    });
  }
});

